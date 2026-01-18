<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Shipment;
use App\Models\DeliveryAttempt;
use Illuminate\Support\Facades\Auth;

class DeliveryAttemptController extends Controller
{
    public function store(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|in:success,customer_not_available,wrong_address,refused,other',
            'notes' => 'nullable|string|max:255',
            'signature' => 'nullable|string',
        ]);

        $attempt = DeliveryAttempt::create([
            'shipment_id' => $shipment->id,
            'courier_id' => Auth::id(),
            'attempt_date' => now(),
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'signature' => $validated['signature'],
        ]);

        // If success, update shipment to delivered
        if ($validated['status'] === 'success') {
            $updateData = ['status' => 'delivered', 'delivery_date' => now()];
            
            // Mark COD as collected if applicable
            if ($shipment->payment_method === 'cod') {
                $updateData['is_cod_collected'] = true;
                $updateData['cod_collected_at'] = now();
            }
            
            $shipment->update($updateData);
            $historyStatus = 'delivered';
            $historyNotes = 'Shipment delivered successfully.' . ($shipment->payment_method === 'cod' ? ' COD collected.' : '');
        } else {
            $historyStatus = 'failed_attempt';
            $historyNotes = 'Delivery attempt failed: ' . str_replace('_', ' ', $validated['status']);
        }

        // Log history
        $shipment->statusHistory()->create([
            'status' => $historyStatus,
            'notes' => $historyNotes . ($validated['notes'] ? ' - ' . $validated['notes'] : ''),
            'updated_by' => Auth::id(),
            'timestamp' => now(),
        ]);

        // Notify Customer
        try {
            \Illuminate\Support\Facades\Notification::route('mail', $shipment->customer->email)
                ->notify(new \App\Notifications\ShipmentStatusUpdated($shipment));
        } catch (\Exception $e) {
            // Silently fail
        }

        return back()->with('success', 'Delivery attempt recorded.');
    }
}
