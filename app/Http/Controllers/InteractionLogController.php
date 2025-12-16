<?php

namespace App\Http\Controllers;

use App\Models\InteractionLog;
use App\Models\Customer;
use App\Models\Staff;
use Illuminate\Http\Request;

class InteractionLogController extends Controller
{
    // Display all interaction logs
    public function index()
    {
        $logs = InteractionLog::with('customer', 'staff')->paginate(10);
        return view('interaction-logs.index', compact('logs'));
    }

    // Show form for creating new log
    public function create()
    {
        $customers = Customer::all();
        $staff = Staff::all();
        return view('interaction-logs.create', compact('customers', 'staff'));
    }

    // Store log in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'notes' => 'required|string|max:1000',
            'customer_id' => 'required|exists:customers,id',
            'staff_id' => 'required|exists:staff,id'
        ]);

        InteractionLog::create($validated);
        return redirect()->route('interaction-logs.index')->with('success', 'Interaction log created successfully');
    }

    // Show single log
    public function show(InteractionLog $interactionLog)
    {
        return view('interaction-logs.show', compact('interactionLog'));
    }

    // Show form for editing log
    public function edit(InteractionLog $interactionLog)
    {
        $customers = Customer::all();
        $staff = Staff::all();
        return view('interaction-logs.edit', compact('interactionLog', 'customers', 'staff'));
    }

    // Update log in database
    public function update(Request $request, InteractionLog $interactionLog)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'notes' => 'required|string|max:1000',
            'customer_id' => 'required|exists:customers,id',
            'staff_id' => 'required|exists:staff,id'
        ]);

        $interactionLog->update($validated);
        return redirect()->route('interaction-logs.show', $interactionLog)->with('success', 'Interaction log updated successfully');
    }

    // Delete log from database
    public function destroy(InteractionLog $interactionLog)
    {
        $interactionLog->delete();
        return redirect()->route('interaction-logs.index')->with('success', 'Interaction log deleted successfully');
    }
}
