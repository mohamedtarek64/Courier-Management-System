<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class SettlementController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Filter by role: if admin see all, if courier see only their own
        $query = Shipment::query();
        if ($user->hasRole('courier')) {
            $query->where('assigned_courier_id', $user->id);
        }

        $stats = [
            'total_shipments' => (clone $query)->count(),
            'delivered' => (clone $query)->where('status', 'delivered')->count(),
            'cod_collected' => (clone $query)->where('is_cod_collected', true)->sum('cod_amount'),
            'total_shipping_fees' => (clone $query)->where('status', 'delivered')->sum('shipping_cost'),
        ];

        // Example commission: 10 per delivered shipment
        $stats['commission'] = $stats['delivered'] * 10;

        $shipments = $query->with(['recipientZone'])->orderBy('updated_at', 'desc')->paginate(10);

        return view('admin.settlements.index', compact('stats', 'shipments'));
    }
}
