<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrderReservation extends Model
{
    protected $table = 'sales_order_reservations';

    protected $primaryKey = 'reservation_id';

    protected $fillable = [
        'so_detail_id',
        'product_id',
        'reserved_quantity',
        'status',
    ];

    public function salesOrderDetail()
    {
        return $this->belongsTo(
            SalesOrderDetail::class,
            'so_detail_id',
            'so_detail_id'
        );
    }

    public function product()
    {
        return $this->belongsTo(
            Product::class,
            'product_id',
            'product_id'
        );
    }
}
