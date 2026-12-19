<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function salesOrders()
{
    return $this->hasMany(SalesOrder::class, 'created_by', 'id');
}

public function purchaseRequestsCreated()
{
    return $this->hasMany(PurchaseRequest::class, 'created_by', 'id');
}

public function purchaseRequestsApproved()
{
    return $this->hasMany(PurchaseRequest::class, 'approved_by', 'id');
}

public function purchaseOrdersCreated()
{
    return $this->hasMany(PurchaseOrder::class, 'created_by', 'id');
}

public function purchaseOrdersApproved()
{
    return $this->hasMany(PurchaseOrder::class, 'approved_by', 'id');
}

public function goodsReceipts()
{
    return $this->hasMany(GoodsReceipt::class, 'received_by', 'id');
}

public function goodsIssues()
{
    return $this->hasMany(GoodsIssue::class, 'issued_by', 'id');
}

public function invoices()
{
    return $this->hasMany(Invoice::class, 'created_by', 'id');
}
}
