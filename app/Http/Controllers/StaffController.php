<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Account;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // Display all staff
    public function index()
    {
        $staff = Staff::with('account')->paginate(10);
        return view('staff.index', compact('staff'));
    }

    // Show form for creating new staff
    public function create()
    {
        $accounts = Account::all();
        return view('staff.create', compact('accounts'));
    }

    // Store staff in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'email' => 'required|email|unique:staff',
            'account_id' => 'required|exists:accounts,id'
        ]);

        Staff::create($validated);
        return redirect()->route('staff.index')->with('success', 'Staff created successfully');
    }

    // Show single staff
    public function show(Staff $staff)
    {
        return view('staff.show', compact('staff'));
    }

    // Show form for editing staff
    public function edit(Staff $staff)
    {
        $accounts = Account::all();
        return view('staff.edit', compact('staff', 'accounts'));
    }

    // Update staff in database
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'account_id' => 'required|exists:accounts,id'
        ]);

        $staff->update($validated);
        return redirect()->route('staff.show', $staff)->with('success', 'Staff updated successfully');
    }

    // Delete staff from database
    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('staff.index')->with('success', 'Staff deleted successfully');
    }
}
