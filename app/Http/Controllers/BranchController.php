<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::with('manager')->paginate(10);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $managers = User::where('role', 'branch_manager')->get();
        return view('admin.branches.create', compact('managers'));
    }

    public function store(\App\Http\Requests\StoreBranchRequest $request)
    {
        Branch::create($request->validated());

        return redirect()->route('branches.index')->with('success', 'Branch created successfully.');
    }

    public function edit(Branch $branch)
    {
        $managers = User::where('role', 'branch_manager')->get();
        return view('admin.branches.edit', compact('branch', 'managers'));
    }

    public function update(\App\Http\Requests\UpdateBranchRequest $request, Branch $branch)
    {
        $branch->update($request->validated());

        return redirect()->route('branches.index')->with('success', 'Branch updated successfully.');
    }

    public function return_branch()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.branches.return_branch', compact('branches'));
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Branch deleted successfully.');
    }
}
