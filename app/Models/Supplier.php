<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'supplier_id';

    protected $fillable = [
        'supplier_name',
        'contact',
    ];

    public function purchaseOrders()
{
    return $this->hasMany(PurchaseOrder::class, 'supplier_id', 'supplier_id');
}
}
