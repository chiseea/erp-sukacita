<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceipt extends Model
{
    protected $table = 'goods_receipt';
    protected $primaryKey = 'receipt_id';

    protected $fillable = [
        'receipt_date',
        'po_id',
        'status',
        'received_by',
    ];

    public function purchaseOrder()
{
    return $this->belongsTo(PurchaseOrder::class, 'po_id', 'po_id');
}

public function details()
{
    return $this->hasMany(GoodsReceiptDetail::class, 'receipt_id', 'receipt_id');
}

public function receiver()
{
    return $this->belongsTo(User::class, 'received_by', 'id');
}
}
