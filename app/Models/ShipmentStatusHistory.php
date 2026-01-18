<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipmentStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'shipment_status_history';
    public $timestamps = false; // Using custom timestamp column

    protected $fillable = [
        'shipment_id',
        'status',
        'notes',
        'location',
        'updated_by',
        'timestamp',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
