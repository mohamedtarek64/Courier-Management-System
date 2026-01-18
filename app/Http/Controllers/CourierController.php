<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $assignedShipments = Shipment::where('assigned_courier_id', $user->id)
            ->whereIn('status', ['assigned', 'out_for_delivery'])
            ->with(['customer', 'recipientZone'])
            ->get();

        $deliveredCount = Shipment::where('assigned_courier_id', $user->id)
            ->where('status', 'delivered')
            ->count();

        return view('courier.dashboard', compact('assignedShipments', 'deliveredCount'));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|in:out_for_delivery,delivered,failed',
            'notes' => 'nullable|string|max:255',
        ]);

        $shipment->update(['status' => $validated['status']]);

        // Log history
        $shipment->statusHistory()->create([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? 'Status updated by courier',
            'updated_by' => Auth::id(),
            'timestamp' => now(),
        ]);

        return back()->with('success', 'Status updated successfully.');
    }

    public function scanner()
    {
        return view('courier.scan');
    }
}
}
