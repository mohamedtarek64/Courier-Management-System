<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Shipment;
use App\Models\Zone;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['customer', 'branch', 'assignedCourier'])->paginate(10);
        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->get();
        $branches = Branch::where('is_active', true)->get();
        $zones = Zone::where('is_active', true)->get();
        return view('admin.shipments.create', compact('customers', 'branches', 'zones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'recipient_address' => 'required|string',
            'recipient_zone_id' => 'required|exists:zones,id',
            'shipment_type' => 'required|in:standard,express,same_day',
            'content_type' => 'required|in:documents,fragile,valuable,standard',
            'weight' => 'required|numeric|min:0',
            'declared_value' => 'required|numeric|min:0',
            'payment_method' => 'required|in:prepaid,cod',
            'cod_amount' => 'required_if:payment_method,cod|numeric|min:0',
            'notes' => 'nullable|string',
            'special_instructions' => 'nullable|string',
        ]);

        // Auto-generate tracking number
        $validated['tracking_number'] = 'SHP-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';

        // Pricing logic (Simple version for now)
        $zone = Zone::find($validated['recipient_zone_id']);
        $basePrice = $zone->base_price;
        $weightSurcharge = $validated['weight'] > 1 ? ($validated['weight'] - 1) * 10 : 0; // Example: 10 per extra kg
        $expressFee = in_array($validated['shipment_type'], ['express', 'same_day']) ? 20 : 0;
        $fragileFee = $validated['content_type'] === 'fragile' ? 15 : 0;
        
        $shippingCost = $basePrice + $weightSurcharge + $expressFee + $fragileFee;
        
        // COD Fee (2% example)
        $codFee = $validated['payment_method'] === 'cod' ? ($validated['cod_amount'] * 0.02) : 0;
        
        $validated['shipping_cost'] = $shippingCost;
        $validated['cod_fee'] = $codFee;
        $validated['total_amount'] = $shippingCost + ($validated['payment_method'] === 'cod' ? $validated['cod_amount'] : 0) + $codFee;

        $shipment = Shipment::create($validated);

        // Activity Log
        \App\Models\ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'created_shipment',
            'model_type' => Shipment::class,
            'model_id' => $shipment->id,
            'properties' => ['tracking_number' => $shipment->tracking_number],
            'ip_address' => $request->ip(),
        ]);

        // Log initial history
        $shipment->statusHistory()->create([
            'status' => 'pending',
            'notes' => 'Shipment created and pending pickup',
            'updated_by' => Auth::id(),
            'timestamp' => now(),
        ]);

        // Notify Customer
        try {
            \Illuminate\Support\Facades\Notification::route('mail', $shipment->customer->email)
                ->notify(new \App\Notifications\ShipmentStatusUpdated($shipment));
        } catch (\Exception $e) {
            // Silently fail if mail not configured
        }

        return redirect()->route('shipments.index')->with('success', 'Shipment created successfully.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['customer', 'branch', 'recipientZone', 'assignedCourier', 'statusHistory', 'deliveryAttempts']);
        return view('admin.shipments.show', compact('shipment'));
    }

    public function assignCourier(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'courier_id' => 'required|exists:users,id',
        ]);

        $shipment->update([
            'assigned_courier_id' => $validated['courier_id'],
            'status' => 'assigned',
        ]);

        // Activity Log
        \App\Models\ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => 'assigned_courier',
            'model_type' => Shipment::class,
            'model_id' => $shipment->id,
            'properties' => ['courier_id' => $validated['courier_id']],
            'ip_address' => $request->ip(),
        ]);

        // Log history
        $shipment->statusHistory()->create([
            'status' => 'assigned',
            'notes' => 'Courier assigned for pickup',
            'updated_by' => Auth::id(),
        ]);

        // Notify Courier
        try {
            $courier = User::find($validated['courier_id']);
            $courier->notify(new \App\Notifications\ShipmentStatusUpdated($shipment));
        } catch (\Exception $e) {
            // Silently fail
        }

        return back()->with('success', 'Courier assigned successfully.');
    }
}
