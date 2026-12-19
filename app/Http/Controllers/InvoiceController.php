<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\SalesOrder;
use App\Support\ErpNotificationSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Memeriksa akses Sales
    |--------------------------------------------------------------------------
    */

    private function authorizeSales()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'sales',
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Memeriksa apakah seluruh barang Sales Order sudah dikeluarkan
    |--------------------------------------------------------------------------
    */

    private function isFullyIssued($salesOrder)
    {
        if ($salesOrder->details->isEmpty()) {
            return false;
        }

        $orderedQuantities = $salesOrder->details
            ->groupBy('product_id')
            ->map(function ($details) {
                return $details->sum('quantity');
            });

        $issuedQuantities = $salesOrder->goodsIssues
            ->where('status', 'Issued')
            ->flatMap(function ($issue) {
                return $issue->details;
            })
            ->groupBy('product_id')
            ->map(function ($details) {
                return $details->sum('issued_quantity');
            });

        foreach ($orderedQuantities as $productId => $orderedQuantity) {
            $issuedQuantity = $issuedQuantities->get($productId, 0);

            if ($issuedQuantity < $orderedQuantity) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Mengambil Sales Order yang memenuhi syarat untuk Invoice
    |--------------------------------------------------------------------------
    */

    private function eligibleSalesOrders()
    {
        return SalesOrder::with([
                'customer',
                'details.product',
                'goodsIssues.details',
            ])
            ->whereDoesntHave('invoice')
            ->whereHas('goodsIssues', function ($query) {
                $query->where('status', 'Issued');
            })
            ->get()
            ->filter(function ($salesOrder) {
                return $this->isFullyIssued($salesOrder);
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Menampilkan daftar Invoice
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $invoices = Invoice::with([
                'salesOrder.customer',
                'details.product',
            ])
            ->orderByDesc('invoice_id')
            ->get();

        $totalInvoices = $invoices->count();

        $unpaidInvoices = $invoices
            ->where('status', 'Unpaid')
            ->count();

        $paidInvoices = $invoices
            ->where('status', 'Paid')
            ->count();

        $totalRevenue = $invoices
            ->where('status', 'Paid')
            ->sum('total_amount');

        return view('invoices.index', compact(
            'invoices',
            'totalInvoices',
            'unpaidInvoices',
            'paidInvoices',
            'totalRevenue'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Form membuat Invoice - Sales
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->authorizeSales();

        $salesOrders = $this->eligibleSalesOrders();

        return view('invoices.create', compact(
            'salesOrders'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Menyimpan Invoice - Sales
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizeSales();

        $request->validate([
            'so_id' => [
                'required',
                'integer',
                'exists:sales_order,so_id',
            ],
        ]);

        try {
            $invoice = DB::transaction(function () use ($request) {
                $salesOrder = SalesOrder::with([
                        'details.product',
                        'goodsIssues.details',
                    ])
                    ->where('so_id', $request->so_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mencegah Invoice ganda
                if (Invoice::where('so_id', $salesOrder->so_id)->exists()) {
                    throw new \Exception(
                        'Sales Order ini sudah memiliki Invoice.'
                    );
                }

                // Memastikan Goods Issue sudah dilakukan
                if (!$salesOrder->goodsIssues->contains('status', 'Issued')) {
                    throw new \Exception(
                        'Sales Order belum memiliki Goods Issue berstatus Issued.'
                    );
                }

                // Memastikan seluruh barang sudah dikeluarkan
                if (!$this->isFullyIssued($salesOrder)) {
                    throw new \Exception(
                        'Jumlah barang yang dikeluarkan belum memenuhi seluruh pesanan.'
                    );
                }

                $totalAmountCents = 0;

                $invoice = Invoice::create([
                    'invoice_date' => now()->toDateString(),
                    'so_id' => $salesOrder->so_id,
                    'status' => 'Unpaid',
                    'total_amount' => 0,
                    'created_by' => Auth::id(),
                ]);

                // Membuat detail Invoice dari Sales Order
                foreach ($salesOrder->details as $detail) {
                    $quantity = (int) $detail->quantity;

                    $unitPriceCents = (int) round(
                        (float) $detail->unit_price * 100
                    );

                    $subtotalCents = $quantity * $unitPriceCents;

                    InvoiceDetail::create([
                        'invoice_id' => $invoice->invoice_id,
                        'product_id' => $detail->product_id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPriceCents / 100,
                        'subtotal' => $subtotalCents / 100,
                    ]);

                    $totalAmountCents += $subtotalCents;
                }

                $invoice->update([
                    'total_amount' => $totalAmountCents / 100,
                ]);

                return $invoice;
            });

            // Notifikasi Invoice baru untuk Manager dan Admin
            ErpNotificationSender::toRoles(
                ['manager', 'admin'],
                'invoice_created_' . $invoice->invoice_id,
                'Invoice Baru',
                'Invoice INV-' . $invoice->invoice_id
                    . ' berhasil dibuat dan berstatus Unpaid.',
                'info',
                route('invoices.show', $invoice->invoice_id, false)
            );

            // Notifikasi Invoice baru untuk Sales pembuatnya
            ErpNotificationSender::toUser(
                $invoice->created_by,
                'invoice_created_' . $invoice->invoice_id,
                'Invoice Baru',
                'Invoice INV-' . $invoice->invoice_id
                    . ' berhasil dibuat dan berstatus Unpaid.',
                'info',
                route('invoices.show', $invoice->invoice_id, false)
            );

            return redirect()
                ->route('invoices.show', $invoice->invoice_id)
                ->with('success', 'Invoice berhasil dibuat.');

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Menampilkan Detail Invoice
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $invoice = Invoice::with([
                'salesOrder.customer',
                'details.product',
                'creator',
            ])
            ->findOrFail($id);

        return view('invoices.show', compact(
            'invoice'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Mengubah Status Invoice Menjadi Paid - Sales
    |--------------------------------------------------------------------------
    */

    public function markAsPaid($id)
    {
        $this->authorizeSales();

        $result = DB::transaction(function () use ($id) {
            $invoice = Invoice::where('invoice_id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($invoice->status === 'Paid') {
                return false;
            }

            if ($invoice->status !== 'Unpaid') {
                throw new \Exception(
                    'Hanya Invoice berstatus Unpaid yang dapat dibayar.'
                );
            }

            $invoice->update([
                'status' => 'Paid',
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Invoice ini sudah berstatus Paid.'
            );
        }

        $invoice = Invoice::findOrFail($id);

        // Notifikasi pembayaran untuk Manager dan Admin
        ErpNotificationSender::toRoles(
            ['manager', 'admin'],
            'invoice_paid_' . $invoice->invoice_id,
            'Invoice Telah Dibayar',
            'Invoice INV-' . $invoice->invoice_id
                . ' telah berhasil dibayar.',
            'success',
            route('invoices.show', $invoice->invoice_id, false)
        );

        // Notifikasi pembayaran untuk Sales pembuat invoice
        ErpNotificationSender::toUser(
            $invoice->created_by,
            'invoice_paid_' . $invoice->invoice_id,
            'Invoice Telah Dibayar',
            'Invoice INV-' . $invoice->invoice_id
                . ' telah berhasil dibayar.',
            'success',
            route('invoices.show', $invoice->invoice_id, false)
        );

        return redirect()
            ->route('invoices.show', $id)
            ->with(
                'success',
                'Status Invoice berhasil diperbarui menjadi Paid.'
            );
    }
}
