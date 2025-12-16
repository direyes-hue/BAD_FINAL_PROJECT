<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Customer;
use App\Models\Category;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    // Display all leads
    public function index()
    {
        $leads = Lead::with('customer')->paginate(10);
        return view('leads.index', compact('leads'));
    }

    // Show form for creating new lead
    public function create()
    {
        $customers = Customer::all();
        $categories = Category::all();
        return view('leads.create', compact('customers', 'categories'));
    }

    // Store lead in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'notes' => 'required|string|max:1000',
            'customer_id' => 'required|exists:customers,id',
            'assigned_sr' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        Lead::create($validated);
        return redirect()->route('leads.index')->with('success', 'Lead created successfully');
    }

    // Show single lead
    public function show(Lead $lead)
    {
        return view('leads.show', compact('lead'));
    }

    // Show form for editing lead
    public function edit(Lead $lead)
    {
        $customers = Customer::all();
        $categories = Category::all();
        return view('leads.edit', compact('lead', 'customers', 'categories'));
    }

    // Update lead in database
    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'notes' => 'required|string|max:1000',
            'customer_id' => 'required|exists:customers,id',
            'assigned_sr' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        $lead->update($validated);
        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully');
    }

    // Delete lead from database
    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully');
    }
}
