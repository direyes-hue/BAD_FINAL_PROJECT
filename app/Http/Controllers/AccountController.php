<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\SystemRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // Display all accounts
    public function index()
    {
        $accounts = Account::paginate(10);
        return view('accounts.index', compact('accounts'));
    }

    // Show form for creating new account
    public function create()
    {
        $systemRoles = SystemRole::all();
        return view('accounts.create', compact('systemRoles'));
    }

    // Store account in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:accounts',
            'password_hash' => 'required|string|min:8',
            'role' => 'required|exists:system_roles,id',
            'created_date' => 'required|date'
        ]);

        $validated['password_hash'] = Hash::make($validated['password_hash']);

        Account::create($validated);
        return redirect()->route('accounts.index')->with('success', 'Account created successfully');
    }

    // Show single account
    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    // Show form for editing account
    public function edit(Account $account)
    {
        $systemRoles = SystemRole::all();
        return view('accounts.edit', compact('account', 'systemRoles'));
    }

    // Update account in database
    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:accounts,username,' . $account->id,
            'password_hash' => 'nullable|string|min:8',
            'role' => 'required|exists:system_roles,id',
            'created_date' => 'required|date'
        ]);

        if ($validated['password_hash']) {
            $validated['password_hash'] = Hash::make($validated['password_hash']);
        } else {
            unset($validated['password_hash']);
        }

        $account->update($validated);
        return redirect()->route('accounts.show', $account)->with('success', 'Account updated successfully');
    }

    // Delete account from database
    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully');
    }
}
