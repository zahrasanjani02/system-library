<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        // Ambil semua user yang punya role selain "member"
        $staff = User::whereHas('roles', function ($query) {
            $query->where('name', '!=', 'member');
        })->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'phone' => 'nullable|string|max:20',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);
        $role = Role::findById($validated['role_id']);
        $user->assignRole($role);

        return redirect()->route('staff.index')->with('success', 'Staff created successfully.');
    }

    public function edit($id)
    {
        // FIX: gunakan 'roles', bukan 'role'
        $staff = User::with('roles')->findOrFail($id);
        $roles = Role::all();
        return view('staff.edit', compact('staff', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|confirmed|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        $staff = User::findOrFail($id);
        $staff->name = $validated['name'];
        $staff->email = $validated['email'];

        if (!empty($validated['password'])) {
            $staff->password = bcrypt($validated['password']);
        }

        $staff->save();

        // FIX: gunakan syncRoles dari Spatie
        $role = Role::findById($validated['role_id']);
        $staff->syncRoles([$role->name]);

        return redirect()->route('staff.index')->with('success', 'Staff updated successfully.');
    }

    public function destroy($id)
    {
        $staff = User::findOrFail($id);

        if (auth()->id() === $staff->id) {
            return redirect()->route('staff.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Staff deleted successfully.');
    }
}
