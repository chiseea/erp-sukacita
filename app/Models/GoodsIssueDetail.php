<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsIssueDetail extends Model
{
    protected $table = 'goods_issue_detail';
    protected $primaryKey = 'issue_detail_id';

    protected $fillable = [
        'issue_id',
        'product_id',
        'batch_lot_id',
        'issued_quantity',
    ];

    public function goodsIssue()
{
    return $this->belongsTo(GoodsIssue::class, 'issue_id', 'issue_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id', 'product_id');
}

public function batchLot()
{
    return $this->belongsTo(ProductBatchLot::class, 'batch_lot_id', 'batch_lot_id');
}
}
