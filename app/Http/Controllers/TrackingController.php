<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Shipment;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function show(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|string|exists:shipments,tracking_number',
        ]);

        $shipment = Shipment::where('tracking_number', $request->tracking_number)
            ->with(['statusHistory.updater', 'recipientZone'])
            ->firstOrFail();

        return view('tracking.result', compact('shipment'));
    }
}
