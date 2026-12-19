<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $table = 'sales_order';
    protected $primaryKey = 'so_id';

    protected $fillable = [
        'order_date',
        'customer_id',
        'status',
        'created_by',
    ];

    public function customer()
{
    return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
}

public function details()
{
    return $this->hasMany(SalesOrderDetail::class, 'so_id', 'so_id');
}

public function goodsIssues()
{
    return $this->hasMany(GoodsIssue::class, 'so_id', 'so_id');
}

public function invoice()
{
    return $this->hasOne(Invoice::class, 'so_id', 'so_id');
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by', 'id');
}
}
