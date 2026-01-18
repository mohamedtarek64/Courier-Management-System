<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierSettlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'courier_id',
        'settlement_date',
        'total_cod_collected',
        'total_shipping_fees',
        'commission_amount',
        'deductions',
        'net_amount',
        'status',
        'approved_by',
        'paid_by',
        'notes',
    ];

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function items()
    {
        return $this->hasMany(SettlementItem::class, 'settlement_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payer()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
