<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Shipment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with(['customer', 'shipment'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.complaints.index', compact('complaints'));
    }

    public function create(Request $request)
    {
        $shipment = null;
        if ($request->has('shipment_id')) {
            $shipment = Shipment::findOrFail($request->shipment_id);
        }
        $customers = Customer::all();
        return view('admin.complaints.create', compact('shipment', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipment_id' => 'nullable|exists:shipments,id',
            'category' => 'required|string',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Complaint::create($validated);

        return redirect()->route('complaints.index')->with('success', 'Complaint registered successfully.');
    }

    public function show(Complaint $complaint)
    {
        return view('admin.complaints.show', compact('complaint'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,closed',
            'resolution_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'resolved' && $complaint->status !== 'resolved') {
            $validated['resolved_by'] = Auth::id();
            $validated['resolved_at'] = now();
        }

        $complaint->update($validated);

        return redirect()->back()->with('success', 'Complaint updated.');
    }
}
