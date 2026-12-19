<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceiptDetail extends Model
{
    protected $table = 'goods_receipt_detail';
    protected $primaryKey = 'receipt_detail_id';

    protected $fillable = [
        'receipt_id',
        'product_id',
        'received_quantity',
    ];

    public function goodsReceipt()
{
    return $this->belongsTo(GoodsReceipt::class, 'receipt_id', 'receipt_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id', 'product_id');
}

public function batchLot()
{
    return $this->hasOne(ProductBatchLot::class, 'receipt_detail_id', 'receipt_detail_id');
}
}
