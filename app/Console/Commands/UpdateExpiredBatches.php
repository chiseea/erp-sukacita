<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\ProductBatchLot;
use App\Models\Inventory;
use App\Models\SalesOrderReservation;
use App\Models\SalesOrderDetail;
use App\Models\PurchaseRequest;
use App\Models\PrDetail;

class UpdateExpiredBatches extends Command
{
    protected $signature = 'batches:update-expired';

    protected $description = 'Memperbarui batch kedaluwarsa dan menyinkronkan stok serta reservasi';

    public function handle()
    {
        try {
            $result = DB::transaction(function () {

                $today = now()->toDateString();

                // 1. Ambil seluruh batch yang sudah kedaluwarsa.
                $batches = ProductBatchLot::whereNotNull('expiration_date')
                    ->whereDate('expiration_date', '<', $today)
                    ->orderBy('product_id')
                    ->orderBy('batch_lot_id')
                    ->lockForUpdate()
                    ->get();

                $pendingByProduct = [];

                foreach ($batches as $batch) {

                    $pending = max(
                        0,
                        $batch->remaining_quantity
                        - $batch->inventory_deducted_quantity
                    );

                    $batch->expiration_status = 'Expired';

                    if ($pending > 0) {
                        $pendingByProduct[$batch->product_id] =
                            ($pendingByProduct[$batch->product_id] ?? 0)
                            + $pending;

                        $batch->inventory_deducted_quantity += $pending;
                    }

                    $batch->save();
                }

                $releasedCount = 0;
                $createdPRCount = 0;
                $affectedSalesOrders = [];

                // 2. Sinkronkan inventory dan reservasi setiap produk.
                foreach ($pendingByProduct as $productId => $expiredQuantity) {

                    $inventory = Inventory::where('product_id', $productId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $newStock = $inventory->stock_on_hand - $expiredQuantity;

                    if ($newStock < 0) {
                        throw new \RuntimeException(
                            "Stok inventory produk {$productId} tidak mencukupi untuk pengurangan batch kedaluwarsa."
                        );
                    }

                    // Hitung stok dari batch yang masih layak dijual.
                    $saleableStock = ProductBatchLot::where('product_id', $productId)
                        ->where('expiration_status', 'Saleable')
                        ->where('remaining_quantity', '>', 0)
                        ->where(function ($query) use ($today) {
                            $query->whereNull('expiration_date')
                                ->orWhereDate('expiration_date', '>=', $today);
                        })
                        ->sum('remaining_quantity');

                    $activeReservations = SalesOrderReservation::where(
                        'product_id',
                        $productId
                    )
                        ->where('status', 'Active')
                        ->lockForUpdate()
                        ->get();

                    // Pastikan seluruh reservasi memiliki SO yang valid.
                    $reservationDetails = SalesOrderDetail::with('salesOrder')
                        ->whereIn(
                            'so_detail_id',
                            $activeReservations->pluck('so_detail_id')
                        )
                        ->get()
                        ->keyBy('so_detail_id');

                    foreach ($activeReservations as $reservation) {

                        $detail = $reservationDetails->get(
                            $reservation->so_detail_id
                        );

                        if (
                            !$detail ||
                            !$detail->salesOrder ||
                            $detail->salesOrder->status !== 'Confirmed'
                        ) {
                            throw new \RuntimeException(
                                "Sales Order untuk reservasi {$reservation->reservation_id} tidak valid."
                            );
                        }
                    }

                    $activeReservedQuantity = $activeReservations->sum(
                        'reserved_quantity'
                    );

                    // 3. Jika stok layak jual tidak cukup untuk reservasi,
                    // hentikan transaksi agar tidak merusak data.
                    if ($activeReservedQuantity > $saleableStock) {

                        // Tanpa informasi batch pada reservasi, sistem
                        // belum dapat menentukan reservasi mana yang aman
                        // dipertahankan jika stok masih tersisa sebagian.
                        if ($saleableStock > 0) {
                            throw new \RuntimeException(
                                "Produk {$productId} masih memiliki stok layak jual, tetapi jumlah reservasi aktif melebihi stok tersebut. Perlu penyesuaian alokasi batch."
                            );
                        }

                        // Jika stok layak jual benar-benar habis,
                        // seluruh reservasi aktif produk ini dilepaskan.
                        foreach ($activeReservations as $reservation) {

                            $detail = $reservationDetails->get(
                                $reservation->so_detail_id
                            );

                            $salesOrder = $detail->salesOrder;

                            $reservation->status = 'Released';
                            $reservation->save();

                            $releasedCount++;

                            $affectedSalesOrders[$salesOrder->so_id] = $salesOrder;
                        }

                        $releaseQuantity = $activeReservedQuantity;

                        if ($releaseQuantity > $inventory->reserved_stock) {
                            throw new \RuntimeException(
                                "Reservasi aktif produk {$productId} melebihi reserved_stock inventory."
                            );
                        }

                        $inventory->reserved_stock -= $releaseQuantity;
                    }

                    // Pastikan batasan inventory tetap terpenuhi.
                    if ($inventory->reserved_stock > $newStock) {
                        throw new \RuntimeException(
                            "Reserved stock produk {$productId} melebihi stok setelah pengurangan batch kedaluwarsa."
                        );
                    }

                    $inventory->stock_on_hand = $newStock;
                    $inventory->save();
                }

                // 4. Buat PR setelah seluruh produk selesai diproses.
                // Satu SO hanya diproses sekali dalam transaksi ini.
                foreach ($affectedSalesOrders as $salesOrder) {

                    $existingPR = PurchaseRequest::where(
                        'so_id',
                        $salesOrder->so_id
                    )->first();

                    $details = SalesOrderDetail::with('reservation')
                        ->where('so_id', $salesOrder->so_id)
                        ->get();

                    $shortageDetails = [];

                    foreach ($details as $detail) {

                        $reservation = $detail->reservation;

                        // Reservasi Released berarti stok yang sebelumnya
                        // dialokasikan tidak lagi tersedia.
                        $releasedQuantity = (
                            $reservation &&
                            $reservation->status === 'Released'
                        )
                            ? $reservation->reserved_quantity
                            : 0;

                        if ($releasedQuantity > 0) {

                            $shortageDetails[] = [
                                'product_id' => $detail->product_id,
                                'quantity' => $releasedQuantity,
                            ];
                        }
                    }

                    if (empty($shortageDetails)) {
                        continue;
                    }

                    if ($existingPR) {

                        // Tambahkan hanya kekurangan yang belum tercatat.
                        foreach ($shortageDetails as $shortage) {

                            $alreadyRequested = PrDetail::where(
                                'pr_id',
                                $existingPR->pr_id
                            )
                                ->where('product_id', $shortage['product_id'])
                                ->sum('requested_quantity');

                            $additionalQuantity = max(
                                0,
                                $shortage['quantity'] - $alreadyRequested
                            );

                            if ($additionalQuantity > 0) {
                                PrDetail::create([
                                    'pr_id' => $existingPR->pr_id,
                                    'product_id' => $shortage['product_id'],
                                    'requested_quantity' => $additionalQuantity,
                                ]);
                            }
                        }

                        continue;
                    }

                    $purchaseRequest = PurchaseRequest::create([
                        'so_id' => $salesOrder->so_id,
                        'pr_date' => $today,
                        'status' => 'Draft',
                        'approval_info' => 'Dibuat otomatis karena stok batch kedaluwarsa.',
                        'created_by' => $salesOrder->created_by ?: null,
                    ]);

                    foreach ($shortageDetails as $shortage) {

                        PrDetail::create([
                            'pr_id' => $purchaseRequest->pr_id,
                            'product_id' => $shortage['product_id'],
                            'requested_quantity' => $shortage['quantity'],
                        ]);
                    }

                    $createdPRCount++;
                }

                return [
                    'expired_batches' => $batches->count(),
                    'deducted_products' => count($pendingByProduct),
                    'released_reservations' => $releasedCount,
                    'created_pr' => $createdPRCount,
                ];
            });

            $this->info(
                "Batch kedaluwarsa diperiksa: {$result['expired_batches']}."
            );

            $this->info(
                "Produk yang stoknya disinkronkan: {$result['deducted_products']}."
            );

            $this->info(
                "Reservasi dilepaskan: {$result['released_reservations']}."
            );

            $this->info(
                "PR Draft baru dibuat: {$result['created_pr']}."
            );

            return self::SUCCESS;

        } catch (\Throwable $e) {

            $this->error('Proses dibatalkan: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
