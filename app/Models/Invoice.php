<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoice';
    protected $primaryKey = 'invoice_id';

    protected $fillable = [
        'invoice_date',
        'so_id',
        'status',
        'total_amount',
        'created_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(
            SalesOrder::class,
            'so_id',
            'so_id'
        );
    }

    public function details()
    {
        return $this->hasMany(
            InvoiceDetail::class,
            'invoice_id',
            'invoice_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by',
            'id'
        );
    }
}
