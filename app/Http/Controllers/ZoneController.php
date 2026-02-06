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

    public function store(\App\Http\Requests\StoreZoneRequest $request)
    {
        Zone::create($request->validated());

        return redirect()->route('zones.index')->with('success', 'Zone created successfully.');
    }

    public function edit(Zone $zone)
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.zones.edit', compact('zone', 'branches'));
    }

    public function update(\App\Http\Requests\UpdateZoneRequest $request, Zone $zone)
    {
        $zone->update($request->validated());

        return redirect()->route('zones.index')->with('success', 'Zone updated successfully.');
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();
        return redirect()->route('zones.index')->with('success', 'Zone deleted successfully.');
    }
}
