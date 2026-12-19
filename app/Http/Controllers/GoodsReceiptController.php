<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\ProductBatchLot;
use App\Models\SalesOrderDetail;
use App\Models\SalesOrderReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodsReceiptController extends Controller
{
    public function index()
    {
        $goodsReceipts = GoodsReceipt::with([
            'purchaseOrder.supplier',
            'details.product',
            'details.batchLot'
        ])
            ->orderBy('receipt_id', 'desc')
            ->paginate(10);

        return view('goods-receipts.index', compact('goodsReceipts'));
    }

    public function create()
    {
        // Ambil PO yang sudah disetujui beserta detail produknya.
        $purchaseOrders = PurchaseOrder::with([
            'supplier',
            'details.product'
        ])
            ->where('status', 'Approved')
            ->orderBy('po_id', 'desc')
            ->get();

        // Hitung seluruh jumlah yang sudah diterima untuk PO tersebut.
        $receivedTotals = [];

        if ($purchaseOrders->isNotEmpty()) {
            $previousReceipts = GoodsReceipt::with('details')
                ->whereIn('po_id', $purchaseOrders->pluck('po_id'))
                ->get();

            foreach ($previousReceipts as $previousReceipt) {
                foreach ($previousReceipt->details as $detail) {
                    $key = $previousReceipt->po_id . '-' . $detail->product_id;

                    $receivedTotals[$key] =
                        ($receivedTotals[$key] ?? 0) + (int) $detail->received_quantity;
                }
            }
        }

        // Tambahkan informasi jumlah diterima dan sisa ke setiap detail PO.
        // Produk yang sudah terpenuhi tidak ditampilkan lagi pada form GR.
        $purchaseOrders = $purchaseOrders->map(function ($po) use ($receivedTotals) {
            $remainingDetails = $po->details->map(function ($detail) use ($po, $receivedTotals) {
                $key = $po->po_id . '-' . $detail->product_id;
                $orderedQuantity = (int) $detail->ordered_quantity;
                $receivedQuantity = (int) ($receivedTotals[$key] ?? 0);
                $remainingQuantity = max(0, $orderedQuantity - $receivedQuantity);

                $detail->setAttribute('ordered_quantity_display', $orderedQuantity);
                $detail->setAttribute('previously_received_quantity', $receivedQuantity);
                $detail->setAttribute('remaining_quantity', $remainingQuantity);

                return $detail;
            })->filter(function ($detail) {
                return $detail->remaining_quantity > 0;
            })->values();

            $po->setRelation('details', $remainingDetails);

            return $po;
        })->filter(function ($po) {
            // PO hanya tersedia jika masih ada minimal satu produk yang belum terpenuhi.
            return $po->details->isNotEmpty();
        })->values();

        // Siapkan data JavaScript di controller agar directive Blade @json
        // tidak perlu memproses closure bertingkat di dalam file Blade.
        $productsByPo = $purchaseOrders->mapWithKeys(function ($po) {
            return [
                $po->po_id => $po->details->map(function ($detail) {
                    return [
                        'product_id' => $detail->product_id,
                        'product_name' => $detail->product->product_name ?? 'Produk',
                        'method' => $detail->product->stock_removal_method ?? '',
                        'ordered_quantity' => $detail->ordered_quantity_display,
                        'previous_quantity' => $detail->previously_received_quantity,
                        'remaining_quantity' => $detail->remaining_quantity,
                    ];
                })->values()->all(),
            ];
        })->all();

        return view('goods-receipts.create', compact('purchaseOrders', 'productsByPo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receipt_date' => 'required|date',
            'po_id' => 'required|exists:purchase_order,po_id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:product,product_id',
            'products.*.received_quantity' => 'required|integer|min:1',
            'products.*.batch_number' => 'required|string|max:100',
            'products.*.expiration_date' => 'nullable|date|after:receipt_date',
        ]);

        DB::transaction(function () use ($validated) {

            // 1. Mengunci PO.
            $purchaseOrder = PurchaseOrder::with('details')
                ->lockForUpdate()
                ->findOrFail($validated['po_id']);

            if ($purchaseOrder->status !== 'Approved') {
                throw ValidationException::withMessages([
                    'po_id' => 'Purchase Order belum disetujui.',
                ]);
            }

            // 2. Mengambil PR sumber PO.
            $purchaseRequest = PurchaseRequest::where(
                'pr_id',
                $purchaseOrder->pr_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $orderedProducts = $purchaseOrder->details->keyBy('product_id');

            // 3. Menghitung penerimaan sebelumnya.
            $previousReceipts = GoodsReceipt::with('details')
                ->where('po_id', $purchaseOrder->po_id)
                ->get();

            $receivedTotals = [];

            foreach ($previousReceipts as $previousReceipt) {
                foreach ($previousReceipt->details as $detail) {
                    $receivedTotals[$detail->product_id] =
                        ($receivedTotals[$detail->product_id] ?? 0)
                        + $detail->received_quantity;
                }
            }

            // 4. Jumlahkan baris berdasarkan produk terlebih dahulu.
            // Ini juga menjaga validasi jika satu produk diterima dalam beberapa batch/lot.
            $currentReceiptTotals = [];

            foreach ($validated['products'] as $item) {
                $productId = $item['product_id'];

                $currentReceiptTotals[$productId] =
                    ($currentReceiptTotals[$productId] ?? 0)
                    + (int) $item['received_quantity'];
            }

            // Validasi total penerimaan setiap produk terhadap sisa PO.
            foreach ($currentReceiptTotals as $productId => $currentQuantity) {

                if (!$orderedProducts->has($productId)) {
                    throw ValidationException::withMessages([
                        'products' => 'Produk tidak sesuai dengan Purchase Order.',
                    ]);
                }

                $orderedQuantity =
                    (int) $orderedProducts[$productId]->ordered_quantity;

                $previousQuantity =
                    (int) ($receivedTotals[$productId] ?? 0);

                $remainingQuantity = max(0, $orderedQuantity - $previousQuantity);

                if ($currentQuantity > $remainingQuantity) {
                    throw ValidationException::withMessages([
                        'products' => 'Total jumlah penerimaan melebihi sisa pesanan produk.',
                    ]);
                }
            }

            // Validasi tambahan untuk setiap baris, termasuk aturan FEFO.
            foreach ($validated['products'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if (
                    $product->stock_removal_method === 'FEFO'
                    && empty($item['expiration_date'])
                ) {
                    throw ValidationException::withMessages([
                        'products' => 'Tanggal kedaluwarsa wajib diisi untuk produk FEFO.',
                    ]);
                }
            }

            // 5. Membuat Goods Receipt.
            $receipt = GoodsReceipt::create([
                'receipt_date' => $validated['receipt_date'],
                'po_id' => $purchaseOrder->po_id,
                'status' => 'Received',
                'received_by' => auth()->id(),
            ]);

            // 6. Menyimpan detail, batch, dan stok.
            foreach ($validated['products'] as $item) {

                $productId = $item['product_id'];
                $receivedQuantity = $item['received_quantity'];

                $detail = $receipt->details()->create([
                    'product_id' => $productId,
                    'received_quantity' => $receivedQuantity,
                ]);

                ProductBatchLot::create([
                    'product_id' => $productId,
                    'receipt_detail_id' => $detail->receipt_detail_id,
                    'batch_number' => $item['batch_number'],
                    'receipt_date' => $validated['receipt_date'],
                    'expiration_date' => $item['expiration_date'] ?: null,
                    'received_quantity' => $receivedQuantity,
                    'remaining_quantity' => $receivedQuantity,
                ]);

                // Cari inventory berdasarkan produk.
                $inventory = Inventory::where('product_id', $productId)
                    ->lockForUpdate()
                    ->first();

                // Buat inventory jika belum tersedia.
                if (!$inventory) {
                    $inventory = Inventory::create([
                        'product_id' => $productId,
                        'stock_on_hand' => 0,
                        'reserved_stock' => 0,
                    ]);
                }

                // Tambahkan stok fisik.
                $inventory->stock_on_hand += $receivedQuantity;
                $inventory->save();

                /*
                 * 7. ALOKASI STOK BERDASARKAN SALES ORDER ASAL PR.
                 */

                if ($purchaseRequest->so_id !== null) {

                    $salesOrderDetails = SalesOrderDetail::with('salesOrder')
                        ->where('so_id', $purchaseRequest->so_id)
                        ->where('product_id', $productId)
                        ->orderBy('so_detail_id')
                        ->lockForUpdate()
                        ->get();

                    $remainingReceived = $receivedQuantity;

                    foreach ($salesOrderDetails as $salesOrderDetail) {

                        if ($remainingReceived <= 0) {
                            break;
                        }

                        if (
                            !$salesOrderDetail->salesOrder ||
                            $salesOrderDetail->salesOrder->status !== 'Confirmed'
                        ) {
                            throw ValidationException::withMessages([
                                'products' => 'Sales Order tidak valid atau belum dikonfirmasi.',
                            ]);
                        }

                        $reservation = SalesOrderReservation::where(
                            'so_detail_id',
                            $salesOrderDetail->so_detail_id
                        )
                            ->lockForUpdate()
                            ->first();

                        // Reservasi Active dihitung sebagai stok
                        // yang sudah dialokasikan.
                        $alreadyReserved = 0;

                        if (
                            $reservation &&
                            $reservation->status === 'Active'
                        ) {
                            $alreadyReserved =
                                $reservation->reserved_quantity;
                        }

                        // Reservasi Fulfilled tidak dialokasikan ulang.
                        if (
                            $reservation &&
                            $reservation->status === 'Fulfilled'
                        ) {
                            continue;
                        }

                        // Hitung kebutuhan yang belum dialokasikan.
                        $remainingDemand = max(
                            0,
                            $salesOrderDetail->quantity - $alreadyReserved
                        );

                        $allocatedQuantity = min(
                            $remainingReceived,
                            $remainingDemand
                        );

                        if ($allocatedQuantity <= 0) {
                            continue;
                        }

                        if ($reservation) {

                            if ($reservation->status === 'Released') {

                                // Aktifkan kembali reservasi.
                                $reservation->reserved_quantity =
                                    $allocatedQuantity;

                                $reservation->status = 'Active';
                                $reservation->save();

                            } else {

                                // Tambahkan alokasi ke reservasi Active.
                                $reservation->reserved_quantity +=
                                    $allocatedQuantity;

                                $reservation->save();
                            }

                        } else {

                            // Buat reservasi baru.
                            SalesOrderReservation::create([
                                'so_detail_id' => $salesOrderDetail->so_detail_id,
                                'product_id' => $productId,
                                'reserved_quantity' => $allocatedQuantity,
                                'status' => 'Active',
                            ]);
                        }

                        // Tambahkan stok yang sudah dialokasikan.
                        $inventory->reserved_stock += $allocatedQuantity;
                        $inventory->save();

                        $remainingReceived -= $allocatedQuantity;
                    }
                }
            }
        });

        return redirect()
            ->route('goods-receipts.index')
            ->with(
                'success',
                'Goods Receipt berhasil disimpan, stok diperbarui, dan alokasi reservasi diproses.'
            );
    }

    public function edit($id)
    {
        return redirect()->route('goods-receipts.index')
            ->with('error', 'Goods Receipt yang sudah disimpan tidak dapat diedit langsung.');
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('goods-receipts.index')
            ->with('error', 'Goods Receipt yang sudah disimpan tidak dapat diedit langsung.');
    }

    public function destroy($id)
    {
        return redirect()->route('goods-receipts.index')
            ->with('error', 'Goods Receipt tidak dapat dihapus langsung karena sudah memengaruhi stok dan Batch/Lot.');
    }
}
