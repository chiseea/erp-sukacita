<?php

namespace App\Http\Controllers;

use App\Models\GoodsIssue;
use App\Models\GoodsIssueDetail;
use App\Models\SalesOrder;
use App\Models\Inventory;
use App\Models\ProductBatchLot;
use App\Models\SalesOrderReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodsIssueController extends Controller
{
    // Menampilkan daftar Goods Issue
    public function index()
    {
        $goodsIssues = GoodsIssue::with([
            'salesOrder.customer',
            'details.product',
            'details.batchLot'
        ])
            ->orderByDesc('issue_id')
            ->paginate(10);

        return view('goods-issues.index', compact('goodsIssues'));
    }

    // Form tambah Goods Issue
    public function create()
    {
        $salesOrders = SalesOrder::with([
            'customer',
            'details.product'
        ])
            ->where('status', 'Confirmed')
            ->whereDoesntHave('goodsIssues')
            ->orderByDesc('so_id')
            ->get();

        return view('goods-issues.create', compact('salesOrders'));
    }

    // Menyimpan Goods Issue
    public function store(Request $request)
    {
        $validated = $request->validate([
            'issue_date' => 'required|date',
            'so_id' => 'required|integer|exists:sales_order,so_id',
        ]);

        DB::transaction(function () use ($validated) {

            // Kunci Sales Order
            $salesOrder = SalesOrder::where('so_id', $validated['so_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($salesOrder->status !== 'Confirmed') {
                throw ValidationException::withMessages([
                    'so_id' => 'Sales Order harus berstatus Confirmed.'
                ]);
            }

            // Cegah Goods Issue ganda
            if (GoodsIssue::where('so_id', $salesOrder->so_id)->exists()) {
                throw ValidationException::withMessages([
                    'so_id' => 'Sales Order ini sudah memiliki Goods Issue.'
                ]);
            }

            $salesOrder->load('details.product');

            if ($salesOrder->details->isEmpty()) {
                throw ValidationException::withMessages([
                    'so_id' => 'Sales Order belum memiliki detail produk.'
                ]);
            }

            $today = now()->toDateString();

            $productAllocations = [];
            $reservationUpdates = [];

            // Kelompokkan detail berdasarkan produk
            $groupedDetails = $salesOrder->details
                ->sortBy('product_id')
                ->groupBy('product_id');

            foreach ($groupedDetails as $productId => $details) {

                $product = $details->first()->product;

                if (!$product) {
                    throw ValidationException::withMessages([
                        'so_id' => 'Data produk tidak ditemukan.'
                    ]);
                }

                $totalQuantity = 0;

                // Periksa reservasi setiap detail SO
                foreach ($details as $detail) {

                    $quantity = (int) $detail->quantity;

                    if ($quantity < 1) {
                        throw ValidationException::withMessages([
                            'so_id' => 'Jumlah pesanan produk tidak valid.'
                        ]);
                    }

                    $reservation = SalesOrderReservation::where(
                        'so_detail_id',
                        $detail->so_detail_id
                    )
                        ->lockForUpdate()
                        ->first();

                    if (
                        !$reservation ||
                        $reservation->status !== 'Active' ||
                        $reservation->reserved_quantity < $quantity
                    ) {
                        throw ValidationException::withMessages([
                            'so_id' => 'Reservasi produk ' .
                                $product->product_name .
                                ' tidak mencukupi atau tidak aktif.'
                        ]);
                    }

                    $totalQuantity += $quantity;

                    $reservationUpdates[] = $reservation;
                }

                // Kunci inventory
                $inventory = Inventory::where(
                    'product_id',
                    $productId
                )
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    throw ValidationException::withMessages([
                        'so_id' => 'Inventory produk ' .
                            $product->product_name .
                            ' tidak ditemukan.'
                    ]);
                }

                if ($inventory->stock_on_hand < $totalQuantity) {
                    throw ValidationException::withMessages([
                        'so_id' => 'Stok fisik produk ' .
                            $product->product_name .
                            ' tidak mencukupi.'
                    ]);
                }

                if ($inventory->reserved_stock < $totalQuantity) {
                    throw ValidationException::withMessages([
                        'so_id' => 'Stok reservasi produk ' .
                            $product->product_name .
                            ' tidak mencukupi.'
                    ]);
                }

                // Ambil batch yang masih layak dikeluarkan
                $batchQuery = ProductBatchLot::where(
                    'product_id',
                    $productId
                )
                    ->where('remaining_quantity', '>', 0)
                    ->where('expiration_status', 'Saleable')
                    ->where(function ($query) use ($today) {
                        $query->whereNull('expiration_date')
                            ->orWhereDate('expiration_date', '>=', $today);
                    });

                // FEFO: tanggal kedaluwarsa paling dekat
                if ($product->stock_removal_method === 'FEFO') {

                    $batchQuery
                        ->whereNotNull('expiration_date')
                        ->orderBy('expiration_date', 'asc')
                        ->orderBy('receipt_date', 'asc');

                } else {

                    // FIFO: tanggal penerimaan paling awal
                    $batchQuery
                        ->orderBy('receipt_date', 'asc');
                }

                $batches = $batchQuery
                    ->orderBy('batch_lot_id', 'asc')
                    ->lockForUpdate()
                    ->get();

                $totalBatchStock = $batches->sum('remaining_quantity');

                if ($totalBatchStock < $totalQuantity) {
                    throw ValidationException::withMessages([
                        'so_id' => 'Stok Batch/Lot produk ' .
                            $product->product_name .
                            ' tidak mencukupi atau tidak tersedia.'
                    ]);
                }

                // Tentukan alokasi batch
                $remainingNeeded = $totalQuantity;
                $batchAllocations = [];

                foreach ($batches as $batch) {

                    if ($remainingNeeded <= 0) {
                        break;
                    }

                    $quantityToIssue = min(
                        $remainingNeeded,
                        (int) $batch->remaining_quantity
                    );

                    $batchAllocations[] = [
                        'batch' => $batch,
                        'quantity' => $quantityToIssue,
                    ];

                    $remainingNeeded -= $quantityToIssue;
                }

                $productAllocations[] = [
                    'inventory' => $inventory,
                    'quantity' => $totalQuantity,
                    'batches' => $batchAllocations,
                ];
            }

            // Buat header Goods Issue
            $goodsIssue = GoodsIssue::create([
                'issue_date' => $validated['issue_date'],
                'so_id' => $salesOrder->so_id,
                'status' => 'Issued',
                'issued_by' => auth()->id(),
            ]);

            // Simpan detail, kurangi batch dan inventory
            foreach ($productAllocations as $allocation) {

                foreach ($allocation['batches'] as $batchAllocation) {

                    $batch = $batchAllocation['batch'];
                    $quantity = $batchAllocation['quantity'];

                    $batch->decrement(
                        'remaining_quantity',
                        $quantity
                    );

                    GoodsIssueDetail::create([
                        'issue_id' => $goodsIssue->issue_id,
                        'product_id' => $batch->product_id,
                        'batch_lot_id' => $batch->batch_lot_id,
                        'issued_quantity' => $quantity,
                    ]);
                }


// Kurangi reservasi terlebih dahulu
$allocation['inventory']->decrement(
    'reserved_stock',
    $allocation['quantity']
);

// Setelah itu kurangi stok fisik
$allocation['inventory']->decrement(
    'stock_on_hand',
    $allocation['quantity']
);

            }

            // Tandai seluruh reservasi SO sebagai terpenuhi
            // reserved_quantity tetap dipertahankan sebagai riwayat
            foreach ($reservationUpdates as $reservation) {

                $reservation->update([
                    'status' => 'Fulfilled',
                ]);
            }
        });

        return redirect()
            ->route('goods-issues.index')
            ->with(
                'success',
                'Goods Issue berhasil disimpan. Stok, batch, dan reservasi berhasil diperbarui.'
            );
    }
}
