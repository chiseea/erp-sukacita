<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_batch_lot', function (Blueprint $table) {
            $table->unsignedInteger('inventory_deducted_quantity')
                ->default(0)
                ->after('expiration_status');
        });
    }

    public function down(): void
    {
        Schema::table('product_batch_lot', function (Blueprint $table) {
            $table->dropColumn('inventory_deducted_quantity');
        });
    }
};
