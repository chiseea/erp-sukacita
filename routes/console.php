<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Memperbarui status batch kedaluwarsa setiap hari.
Schedule::command('batches:update-expired')
    ->daily();

// Memeriksa stok minimum dan batch kedaluwarsa
// serta mengirim notifikasi ERP setiap hari pukul 08.00.
Schedule::command('erp:generate-notifications')
    ->dailyAt('08:00')
    ->timezone('Asia/Makassar');
