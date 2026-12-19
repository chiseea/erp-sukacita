<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoDetail extends Model
{
    protected $table = 'po_detail';
    protected $primaryKey = 'po_detail_id';

    protected $fillable = [
        'po_id',
        'product_id',
        'ordered_quantity',
        'unit_price',
    ];

    public function purchaseOrder()
{
    return $this->belongsTo(PurchaseOrder::class, 'po_id', 'po_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id', 'product_id');
}
}
