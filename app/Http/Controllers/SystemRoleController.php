<?php

namespace App\Http\Controllers;

use App\Models\SystemRole;
use Illuminate\Http\Request;

class SystemRoleController extends Controller
{
    // Display all system roles
    public function index()
    {
        $roles = SystemRole::paginate(10);
        return view('system-roles.index', compact('roles'));
    }

    // Show form for creating new role
    public function create()
    {
        return view('system-roles.create');
    }

    // Store role in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => 'required|string|max:255|unique:system_roles',
            'description' => 'required|string|max:1000'
        ]);

        SystemRole::create($validated);
        return redirect()->route('system-roles.index')->with('success', 'System role created successfully');
    }

    // Show single role
    public function show(SystemRole $systemRole)
    {
        return view('system-roles.show', compact('systemRole'));
    }

    // Show form for editing role
    public function edit(SystemRole $systemRole)
    {
        return view('system-roles.edit', compact('systemRole'));
    }

    // Update role in database
    public function update(Request $request, SystemRole $systemRole)
    {
        $validated = $request->validate([
            'role_name' => 'required|string|max:255|unique:system_roles,role_name,' . $systemRole->id,
            'description' => 'required|string|max:1000'
        ]);

        $systemRole->update($validated);
        return redirect()->route('system-roles.show', $systemRole)->with('success', 'System role updated successfully');
    }

    // Delete role from database
    public function destroy(SystemRole $systemRole)
    {
        $systemRole->delete();
        return redirect()->route('system-roles.index')->with('success', 'System role deleted successfully');
    }
}
