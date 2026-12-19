<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
    protected $table = 'purchase_request';
    protected $primaryKey = 'pr_id';

    protected $fillable = [
        'so_id',
        'pr_date',
        'status',
        'approval_info',
        'created_by',
        'approved_by',
    ];

    public function details()
    {
        return $this->hasMany(PrDetail::class, 'pr_id', 'pr_id');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'pr_id', 'pr_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'so_id', 'so_id');
    }
}
