<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Zone;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('zone')->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $zones = Zone::where('is_active', true)->get();
        return view('admin.customers.create', compact('zones'));
    }

    public function store(\App\Http\Requests\StoreCustomerRequest $request)
    {
        Customer::create($request->validated());

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        $zones = Zone::where('is_active', true)->get();
        return view('admin.customers.edit', compact('customer', 'zones'));
    }

    public function update(\App\Http\Requests\UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
