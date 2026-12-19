<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsIssue extends Model
{
    protected $table = 'goods_issue';
    protected $primaryKey = 'issue_id';

    protected $fillable = [
        'issue_date',
        'so_id',
        'status',
        'issued_by',
    ];

    public function salesOrder()
{
    return $this->belongsTo(SalesOrder::class, 'so_id', 'so_id');
}

public function details()
{
    return $this->hasMany(GoodsIssueDetail::class, 'issue_id', 'issue_id');
}

public function issuer()
{
    return $this->belongsTo(User::class, 'issued_by', 'id');
}
}
