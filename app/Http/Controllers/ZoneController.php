<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::with('branch')->paginate(10);
        return view('admin.zones.index', compact('zones'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.zones.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        Zone::create($validated);

        return redirect()->route('zones.index')->with('success', 'Zone created successfully.');
    }

    public function edit(Zone $zone)
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.zones.edit', compact('zone', 'branches'));
    }

    public function update(Request $request, Zone $zone)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $zone->update($validated);

        return redirect()->route('zones.index')->with('success', 'Zone updated successfully.');
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();
        return redirect()->route('zones.index')->with('success', 'Zone deleted successfully.');
    }
}
