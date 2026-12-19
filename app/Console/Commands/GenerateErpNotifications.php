<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductBatchLot;
use App\Notifications\ErpAlertNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateErpNotifications extends Command
{
    protected $signature = 'erp:generate-notifications';

    protected $description = 'Generate automatic ERP notifications';

    public function handle(): int
    {
        $this->checkLowStock();
        $this->checkExpiringBatches();

        $this->info('ERP notifications generated successfully.');

        return self::SUCCESS;
    }

    /**
     * Pemeriksaan stok minimum.
     */
    private function checkLowStock(): void
    {
        $products = Product::with('inventory')
            ->where('minimum_stock', '>', 0)
            ->get();

        foreach ($products as $product) {
            $inventory = $product->inventory;

            if (!$inventory) {
                continue;
            }

            if ($inventory->available_stock <= $product->minimum_stock) {
                $key = 'low_stock_product_' . $product->product_id;

                $message = "Stok {$product->product_name} tersisa "
                    . "{$inventory->available_stock} unit. "
                    . "Batas minimum: {$product->minimum_stock} unit.";

                $this->sendToRoles(
                    ['manager', 'admin', 'warehouse'],
                    $key,
                    'Stok Produk Menipis',
                    $message,
                    'warning'
                );
            }
        }
    }

    /**
     * Pemeriksaan batch kedaluwarsa.
     */
    private function checkExpiringBatches(): void
    {
        $batches = ProductBatchLot::with('product')
            ->where('remaining_quantity', '>', 0)
            ->get();

        $today = Carbon::today();
        $limitDate = $today->copy()->addDays(30);

        foreach ($batches as $batch) {
            if (
                $batch->expiration_status === 'Expired'
                || (
                    $batch->expiration_date !== null
                    && Carbon::parse($batch->expiration_date)->lt($today)
                )
            ) {
                $key = 'expired_batch_' . $batch->batch_lot_id;

                $this->sendToRoles(
                    ['manager', 'admin', 'warehouse'],
                    $key,
                    'Batch Produk Kedaluwarsa',
                    "Batch {$batch->batch_number} untuk produk "
                        . "{$batch->product->product_name} telah kedaluwarsa. "
                        . "Sisa: {$batch->remaining_quantity} unit.",
                    'danger'
                );

                continue;
            }

            if ($batch->expiration_date === null) {
                continue;
            }

            $expirationDate = Carbon::parse($batch->expiration_date);

            if ($expirationDate->betweenIncluded($today, $limitDate)) {
                $key = 'expiring_batch_' . $batch->batch_lot_id;

                $this->sendToRoles(
                    ['manager', 'admin', 'warehouse'],
                    $key,
                    'Batch Mendekati Kedaluwarsa',
                    "Batch {$batch->batch_number} untuk produk "
                        . "{$batch->product->product_name} akan kedaluwarsa pada "
                        . $expirationDate->format('d-m-Y') . '.',
                    'warning'
                );
            }
        }
    }

    /**
     * Mengirim notifikasi berdasarkan role.
     */
    private function sendToRoles(
        array $roles,
        string $key,
        string $title,
        string $message,
        string $severity
    ): void {
        $users = User::whereIn('role', $roles)
            ->where('is_active', true)
            ->get();

        foreach ($users as $user) {
            $alreadyExists = $user->notifications()
                ->where('type', ErpAlertNotification::class)
                ->where('data->key', $key)
                ->exists();

            if ($alreadyExists) {
                continue;
            }

            $user->notify(
                new ErpAlertNotification(
                    $key,
                    $title,
                    $message,
                    $severity
                )
            );
        }
    }
}
