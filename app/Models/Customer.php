<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'customer_id';

    protected $fillable = [
        'customer_name',
        'contact',
    ];

    // Relasi ke Sales Order
    public function salesOrders()
    {
        return $this->hasMany(
            SalesOrder::class,
            'customer_id',
            'customer_id'
        );
    }

    // Relasi ke Invoice melalui Sales Order
    public function invoices()
    {
        return $this->hasManyThrough(
            Invoice::class,
            SalesOrder::class,
            'customer_id',
            'so_id',
            'customer_id',
            'so_id'
        );
    }
}
