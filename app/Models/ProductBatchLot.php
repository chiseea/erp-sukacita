<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBatchLot extends Model
{
    protected $table = 'product_batch_lot';
    protected $primaryKey = 'batch_lot_id';

    protected $fillable = [
        'product_id',
        'receipt_detail_id',
        'batch_number',
        'receipt_date',
        'expiration_date',
        'received_quantity',
        'remaining_quantity',
        'expiration_status',
        'inventory_deducted_quantity',
    ];

    public function product()
{
    return $this->belongsTo(Product::class, 'product_id', 'product_id');
}

public function goodsReceiptDetail()
{
    return $this->belongsTo(GoodsReceiptDetail::class, 'receipt_detail_id', 'receipt_detail_id');
}

public function goodsIssueDetails()
{
    return $this->hasMany(GoodsIssueDetail::class, 'batch_lot_id', 'batch_lot_id');
}
}
