<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrderDetail extends Model
{
    protected $table = 'sales_order_detail';
    protected $primaryKey = 'so_detail_id';

    protected $fillable = [
        'so_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    public function salesOrder()
{
    return $this->belongsTo(SalesOrder::class, 'so_id', 'so_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id', 'product_id');
}

public function reservation()
{
    return $this->hasOne(
        SalesOrderReservation::class,
        'so_detail_id',
        'so_detail_id'
    );
}
}
