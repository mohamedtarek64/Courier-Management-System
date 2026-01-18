<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Shipment;
use DB;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Shipment Status Distribution
        $statusDistribution = Shipment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // 2. Revenue & Volume Last 7 Days
        $dailyStats = Shipment::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as shipments'),
                DB::raw('SUM(shipping_cost) as revenue')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // 3. Top Couriers (Performance)
        $courierPerformance = Shipment::where('status', 'delivered')
            ->select('assigned_courier_id', DB::raw('count(*) as delivered_count'))
            ->with('assignedCourier')
            ->groupBy('assigned_courier_id')
            ->orderBy('delivered_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.reports.index', compact('statusDistribution', 'dailyStats', 'courierPerformance'));
    }

    public function exportPDF()
    {
        $dailyStats = Shipment::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as shipments'),
                DB::raw('SUM(shipping_cost) as revenue')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', compact('dailyStats'));
        return $pdf->download('daily-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ShipmentsExport, 'shipments-' . now()->format('Y-m-d') . '.xlsx');
    }
}
