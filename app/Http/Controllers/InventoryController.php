<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ProductBatchLot;
use Illuminate\Support\Facades\Artisan;

class InventoryController extends Controller
{
    // Menampilkan seluruh data inventory
    public function index()
    {
        $inventories = Inventory::with('product')
            ->orderBy('inventory_id', 'desc')
            ->paginate(10);

        return view('inventories.index', compact('inventories'));
    }

    // Menampilkan daftar batch kedaluwarsa
    public function expired()
    {
        // Menjalankan sinkronisasi batch kedaluwarsa,
        // inventory, dan reservasi secara otomatis.
        Artisan::call('batches:update-expired');

        // Mengambil hasil command
        $commandOutput = Artisan::output();

        // Mengambil daftar batch kedaluwarsa
        $expiredBatches = ProductBatchLot::with('product')
            ->where('expiration_status', 'Expired')
            ->orderBy('expiration_date', 'asc')
            ->paginate(10);

        return view('inventories.expired', compact(
            'expiredBatches',
            'commandOutput'
        ));
    }
}
