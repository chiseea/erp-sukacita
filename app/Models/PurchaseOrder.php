<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_order';
    protected $primaryKey = 'po_id';

    protected $fillable = [
        'po_date',
        'supplier_id',
        'pr_id',
        'status',
        'created_by',
        'approved_by',
    ];

    public function supplier()
{
    return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
}

public function purchaseRequest()
{
    return $this->belongsTo(PurchaseRequest::class, 'pr_id', 'pr_id');
}

public function details()
{
    return $this->hasMany(PoDetail::class, 'po_id', 'po_id');
}

public function goodsReceipts()
{
    return $this->hasMany(GoodsReceipt::class, 'po_id', 'po_id');
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by', 'id');
}

public function approver()
{
    return $this->belongsTo(User::class, 'approved_by', 'id');
}
}
