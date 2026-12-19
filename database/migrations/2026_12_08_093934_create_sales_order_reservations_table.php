
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_order_reservations', function (Blueprint $table) {
            $table->bigIncrements('reservation_id');

            // Mengikuti tipe INT signed pada tabel sumber
            $table->integer('so_detail_id');
            $table->integer('product_id');

            $table->unsignedInteger('reserved_quantity');

            $table->string('status', 30)->default('Active');

            $table->timestamps();

            $table->unique('so_detail_id', 'uq_reservation_so_detail');

            $table->index('product_id', 'idx_reservation_product');
            $table->index('status', 'idx_reservation_status');

            $table->foreign('so_detail_id', 'fk_reservation_so_detail')
                ->references('so_detail_id')
                ->on('sales_order_detail');

            $table->foreign('product_id', 'fk_reservation_product')
                ->references('product_id')
                ->on('product');
        });

        DB::statement("
            ALTER TABLE sales_order_reservations
            ADD CONSTRAINT chk_reservation_quantity
            CHECK (reserved_quantity > 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_order_reservations');
    }
};
