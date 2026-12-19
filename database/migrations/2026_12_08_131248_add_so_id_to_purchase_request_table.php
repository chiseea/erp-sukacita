<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_request', function (Blueprint $table) {
            $table->integer('so_id')
                ->nullable()
                ->after('pr_id');

            $table->foreign('so_id', 'fk_pr_sales_order')
                ->references('so_id')
                ->on('sales_order')
                ->nullOnDelete();

            $table->index('so_id', 'idx_pr_so_id');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_request', function (Blueprint $table) {
            $table->dropForeign('fk_pr_sales_order');
            $table->dropIndex('idx_pr_so_id');
            $table->dropColumn('so_id');
        });
    }
};
