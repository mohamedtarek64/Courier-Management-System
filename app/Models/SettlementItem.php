<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettlementItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'settlement_id',
        'shipment_id',
        'cod_amount',
        'shipping_fee',
    ];

    public function settlement()
    {
        return $this->belongsTo(CourierSettlement::class, 'settlement_id');
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
