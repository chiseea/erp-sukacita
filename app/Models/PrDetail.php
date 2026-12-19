<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrDetail extends Model
{
    protected $table = 'pr_detail';
    protected $primaryKey = 'pr_detail_id';

    protected $fillable = [
        'pr_id',
        'product_id',
        'requested_quantity',
    ];

    public function purchaseRequest()
{
    return $this->belongsTo(PurchaseRequest::class, 'pr_id', 'pr_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id', 'product_id');
}
}
