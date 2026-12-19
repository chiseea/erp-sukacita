<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\ProductBatchLot;
use App\Models\SalesOrderReservation;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesOrderController extends Controller
{
    public function index()
    {
        $salesOrders = SalesOrder::with([
            'customer',
            'details.product'
        ])
            ->orderBy('so_id', 'desc')
            ->paginate(10);

        return view('sales-orders.index', compact('salesOrders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('customer_name')->get();
        $products = Product::orderBy('product_name')->get();

        return view('sales-orders.create', compact(
            'customers',
            'products'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_date' => 'required|date',
            'customer_id' => 'required|exists:customer,customer_id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|distinct|exists:product,product_id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $salesOrder = SalesOrder::create([
                'order_date' => $validated['order_date'],
                'customer_id' => $validated['customer_id'],
                'status' => 'Draft',
                'created_by' => auth()->id(),
            ]);

            $details = [];

            foreach ($validated['products'] as $item) {
                $details[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ];
            }

            $salesOrder->details()->createMany($details);
        });

        return redirect()
            ->route('sales-orders.index')
            ->with('success', 'Sales Order berhasil ditambahkan.');
    }

    public function confirm($id)
    {
        $message = '';

        DB::transaction(function () use ($id, &$message) {

            // 1. Mengunci Sales Order agar tidak dikonfirmasi dua kali.
            $salesOrder = SalesOrder::with('details.product')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($salesOrder->status !== 'Draft') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya Sales Order Draft yang dapat dikonfirmasi.',
                ]);
            }

            if ($salesOrder->details->isEmpty()) {
                throw ValidationException::withMessages([
                    'products' => 'Sales Order belum memiliki detail produk.',
                ]);
            }

            $shortages = [];

            /*
             * 2. PENGECEKAN DAN RESERVASI STOK
             * Hanya menghitung stok batch yang masih layak dijual.
             */
            foreach ($salesOrder->details as $detail) {

                $inventory = Inventory::where(
                    'product_id',
                    $detail->product_id
                )
                    ->lockForUpdate()
                    ->first();

                $reservedStock = $inventory?->reserved_stock ?? 0;

                // Mengambil batch yang masih Saleable dan belum kedaluwarsa.
                $saleableBatches = ProductBatchLot::where(
                    'product_id',
                    $detail->product_id
                )
                    ->where('expiration_status', 'Saleable')
                    ->where('remaining_quantity', '>', 0)
                    ->where(function ($query) {
                        $query->whereNull('expiration_date')
                            ->orWhereDate(
                                'expiration_date',
                                '>=',
                                now()->toDateString()
                            );
                    })
                    ->lockForUpdate()
                    ->get();

                // Menghitung total stok dari batch yang layak dijual.
                $saleableStock = $saleableBatches->sum(
                    'remaining_quantity'
                );

                // Mengurangi stok layak jual dengan reservasi yang sudah ada.
                $availableStock = max(
                    0,
                    $saleableStock - $reservedStock
                );

                $reservedQuantity = min(
                    $detail->quantity,
                    $availableStock
                );

                $shortageQuantity =
                    $detail->quantity - $reservedQuantity;

                // Reservasi stok yang tersedia.
                if ($reservedQuantity > 0) {

                    if (!$inventory) {
                        throw new \RuntimeException(
                            'Data inventory produk tidak ditemukan.'
                        );
                    }

                    $inventory->increment(
                        'reserved_stock',
                        $reservedQuantity
                    );

                    SalesOrderReservation::create([
                        'so_detail_id' => $detail->so_detail_id,
                        'product_id' => $detail->product_id,
                        'reserved_quantity' => $reservedQuantity,
                        'status' => 'Active',
                    ]);
                }

                // Mencatat kekurangan stok untuk SO ini.
                if ($shortageQuantity > 0) {
                    $shortages[] = [
                        'product_id' => $detail->product_id,
                        'requested_quantity' => $shortageQuantity,
                    ];
                }
            }

            /*
             * 3. MEMBUAT PURCHASE REQUEST BERDASARKAN SO INI
             */
            if (!empty($shortages)) {

                $purchaseRequest = PurchaseRequest::create([
                    'so_id' => $salesOrder->so_id,
                    'pr_date' => now()->toDateString(),
                    'status' => 'Draft',
                    'approval_info' => 'Dibuat otomatis dari Sales Order #' .
                        $salesOrder->so_id,
                    'created_by' => auth()->id(),
                    'approved_by' => null,
                ]);

                $purchaseRequest->details()->createMany($shortages);

                $message = 'SO berhasil dikonfirmasi dan PR Draft otomatis berhasil dibuat.';

            } else {

                $message = 'SO berhasil dikonfirmasi. Seluruh kebutuhan stok berhasil direservasi.';
            }

            /*
             * 4. MENGUBAH STATUS SALES ORDER
             */
            $salesOrder->update([
                'status' => 'Confirmed',
            ]);
        });

        return redirect()
            ->route('sales-orders.index')
            ->with('success', $message);
    }

    public function edit($id)
    {
        $salesOrder = SalesOrder::with('details.product')
            ->findOrFail($id);

        if ($salesOrder->status !== 'Draft') {
            return redirect()
                ->route('sales-orders.index')
                ->with('error', 'Hanya Sales Order Draft yang bisa diedit.');
        }

        $customers = Customer::orderBy('customer_name')->get();
        $products = Product::orderBy('product_name')->get();

        return view('sales-orders.edit', compact(
            'salesOrder',
            'customers',
            'products'
        ));
    }

    public function update(Request $request, $id)
    {
        $salesOrder = SalesOrder::findOrFail($id);

        if ($salesOrder->status !== 'Draft') {
            return redirect()
                ->route('sales-orders.index')
                ->with('error', 'Sales Order tidak dapat diubah.');
        }

        $validated = $request->validate([
            'order_date' => 'required|date',
            'customer_id' => 'required|exists:customer,customer_id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|distinct|exists:product,product_id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $salesOrder) {

            $salesOrder->update([
                'order_date' => $validated['order_date'],
                'customer_id' => $validated['customer_id'],
            ]);

            $salesOrder->details()->delete();

            $details = [];

            foreach ($validated['products'] as $item) {
                $details[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ];
            }

            $salesOrder->details()->createMany($details);
        });

        return redirect()
            ->route('sales-orders.index')
            ->with('success', 'Sales Order berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $salesOrder = SalesOrder::with([
            'goodsIssues',
            'invoice'
        ])->findOrFail($id);

        if ($salesOrder->status !== 'Draft') {
            return redirect()
                ->route('sales-orders.index')
                ->with('error', 'Hanya Sales Order Draft yang bisa dihapus.');
        }

        if (
            $salesOrder->goodsIssues->isNotEmpty() ||
            $salesOrder->invoice
        ) {
            return redirect()
                ->route('sales-orders.index')
                ->with('error', 'Sales Order sudah memiliki transaksi lanjutan dan tidak bisa dihapus.');
        }

        DB::transaction(function () use ($salesOrder) {
            $salesOrder->details()->delete();
            $salesOrder->delete();
        });

        return redirect()
            ->route('sales-orders.index')
            ->with('success', 'Sales Order berhasil dihapus.');
    }
}
