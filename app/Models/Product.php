<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product';
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'product_name',
        'category',
        'variation',
        'size',
        'price',
        'minimum_stock',
        'stock_removal_method',
    ];

    public function inventory()
{
    return $this->hasOne(Inventory::class, 'product_id', 'product_id');
}

public function salesOrderDetails()
{
    return $this->hasMany(SalesOrderDetail::class, 'product_id', 'product_id');
}

public function purchaseRequestDetails()
{
    return $this->hasMany(PrDetail::class, 'product_id', 'product_id');
}

public function purchaseOrderDetails()
{
    return $this->hasMany(PoDetail::class, 'product_id', 'product_id');
}

public function goodsReceiptDetails()
{
    return $this->hasMany(GoodsReceiptDetail::class, 'product_id', 'product_id');
}

public function goodsIssueDetails()
{
    return $this->hasMany(GoodsIssueDetail::class, 'product_id', 'product_id');
}

public function invoiceDetails()
{
    return $this->hasMany(InvoiceDetail::class, 'product_id', 'product_id');
}

public function batchLots()
{
    return $this->hasMany(ProductBatchLot::class, 'product_id', 'product_id');
}

public function reservations()
{
    return $this->hasMany(
        SalesOrderReservation::class,
        'product_id',
        'product_id'
    );
}
}
