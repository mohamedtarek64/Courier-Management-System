<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Shipment::select(
                'customer_id',
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total_shipments'),
                DB::raw('SUM(shipping_cost) as total_shipping_cost'),
                DB::raw('SUM(cod_amount) as total_cod_collected')
            )
            ->with('customer')
            ->groupBy('customer_id', 'month')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function show($customerId, $month)
    {
        $customer = \App\Models\Customer::findOrFail($customerId);
        $shipments = Shipment::where('customer_id', $customerId)
            ->where(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'), $month)
            ->with(['recipientZone'])
            ->get();

        $stats = [
            'total_shipments' => $shipments->count(),
            'total_shipping_cost' => $shipments->sum('shipping_cost'),
            'total_cod_collected' => $shipments->where('is_cod_collected', true)->sum('cod_amount'),
            'month' => $month
        ];

        return view('admin.invoices.show', compact('customer', 'shipments', 'stats'));
    }

    public function exportPDF($customerId, $month)
    {
        $customer = \App\Models\Customer::findOrFail($customerId);
        $shipments = Shipment::where('customer_id', $customerId)
            ->where(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'), $month)
            ->with(['recipientZone'])
            ->get();

        $stats = [
            'total_shipments' => $shipments->count(),
            'total_shipping_cost' => $shipments->sum('shipping_cost'),
            'total_cod_collected' => $shipments->where('is_cod_collected', true)->sum('cod_amount'),
            'month' => $month
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.invoices.pdf', compact('customer', 'shipments', 'stats'));
        return $pdf->download('invoice-' . $customer->id . '-' . $month . '.pdf');
    }
}
