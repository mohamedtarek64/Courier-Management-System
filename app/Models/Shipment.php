<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tracking_number',
        'customer_id',
        'branch_id',
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'recipient_zone_id',
        'shipment_type',
        'content_type',
        'weight',
        'declared_value',
        'payment_method',
        'cod_amount',
        'shipping_cost',
        'cod_fee',
        'total_amount',
        'is_cod_collected',
        'cod_collected_at',
        'status',
        'assigned_courier_id',
        'delivery_courier_id',
        'pickup_date',
        'delivery_date',
        'notes',
        'special_instructions',
        'created_by',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function recipientZone()
    {
        return $this->belongsTo(Zone::class, 'recipient_zone_id');
    }

    public function assignedCourier()
    {
        return $this->belongsTo(User::class, 'assigned_courier_id');
    }

    public function deliveryCourier()
    {
        return $this->belongsTo(User::class, 'delivery_courier_id');
    }

    public function getBarcodeSVGAttribute()
    {
        $generator = new \Picqer\Barcode\BarcodeGeneratorSVG();
        return $generator->getBarcode($this->tracking_number, $generator::TYPE_CODE_128, 2, 60);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusHistory()
    {
        return $this->hasMany(ShipmentStatusHistory::class);
    }

    public function deliveryAttempts()
    {
        return $this->hasMany(DeliveryAttempt::class);
    }
}
