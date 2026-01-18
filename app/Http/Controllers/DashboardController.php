<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Complaint;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalShipments = Shipment::count();
        $monthlyRevenue = Shipment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('shipping_cost');
            
        $deliveryRate = $totalShipments > 0 
            ? round((Shipment::where('status', 'delivered')->count() / $totalShipments) * 100, 1)
            : 0;
            
        $openComplaints = Complaint::where('status', 'pending')->count();
        
        $recentActivity = ActivityLog::with('user')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalShipments',
            'monthlyRevenue',
            'deliveryRate',
            'openComplaints',
            'recentActivity'
        ));
    }
}
