<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Display all customers
    public function index()
    {
        $customers = Customer::paginate(10);
        return view('customers.index', compact('customers'));
    }

    // Show form for creating new customer
    public function create()
    {
        return view('customers.create');
    }

    // Store customer in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_info' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'status' => 'required|string|in:Active,Inactive,Pending'
        ]);

        Customer::create($validated);
        return redirect()->route('customers.index')->with('success', 'Customer created successfully');
    }

    // Show single customer
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    // Show form for editing customer
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    // Update customer in database
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_info' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'status' => 'required|string|in:Active,Inactive,Pending'
        ]);

        $customer->update($validated);
        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated successfully');
    }

    // Delete customer from database
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully');
    }
}
