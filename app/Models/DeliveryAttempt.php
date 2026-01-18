<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'courier_id',
        'attempt_date',
        'status',
        'notes',
        'proof_of_delivery',
        'recipient_signature',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
}
