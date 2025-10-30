<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Exception;

class RoleController extends Controller
{
    /**
     * Tampilkan daftar semua Role.
     */
    public function index()
    {
        // Ambil data Role dengan eager loading relasi permissions, lalu paginasi
        $roles = Role::with('permissions', 'users')->paginate(10);
        
        // Return view dengan data
        return view('roles.index', compact('roles'));
    }

    /**
     * Tampilkan form untuk membuat Role baru.
     */
    public function create()
    {
        // Ambil semua Permission untuk ditampilkan di form
        $permissions = Permission::all();
        
        return view('roles.create', compact('permissions'));
    }

    /**
     * Simpan data Role baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data request
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id' // Pastikan ID permission valid
        ]);

        // Pisahkan permissions dari data utama
        $permissions = $validated['permissions'] ?? [];
        unset($validated['permissions']);

        // Buat Role baru
        $role = Role::create($validated);

        // Attach permissions ke Role
        if (!empty($permissions)) {
            $role->permissions()->attach($permissions);
        }

        return redirect()->route('user-roles.index')->with('success', 'Role berhasil dibuat!');
    }

    /**
     * Tampilkan detail Role tertentu.
     * Menggunakan Route Model Binding ($user_role)
     */
    public function show(Role $user_role)
    {
        // Eager load relasi permissions dan users
        $user_role->load('permissions', 'users');
        
        return view('roles.show', compact('user_role'));
    }

    /**
     * Tampilkan form untuk mengedit Role.
     * Menggunakan Route Model Binding ($user_role)
     */
    public function edit(Role $user_role)
    {
        // Ambil semua Permission dan eager load permissions milik role saat ini
        $permissions = Permission::all();
        $user_role->load('permissions');
        
        return view('roles.edit', compact('user_role', 'permissions'));
    }

    /**
     * Update data Role di database.
     * Menggunakan Route Model Binding ($user_role)
     */
    public function update(Request $request, Role $user_role)
    {
        // Validasi data request, abaikan nama role saat ini untuk unique check
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $user_role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $permissions = $validated['permissions'] ?? [];
        unset($validated['permissions']);

        // Update data Role
        $user_role->update($validated);

        // Sinkronisasi permissions (menghapus yang hilang, menambahkan yang baru)
        $user_role->permissions()->sync($permissions);

        return redirect()->route('user-roles.index')->with('success', 'Role berhasil diupdate!');
    }

    /**
     * Hapus Role dari database.
     * Menggunakan Route Model Binding ($user_role)
     */
    public function destroy(Role $user_role)
    {
        // Cek jika ada user yang masih menggunakan role ini
        if ($user_role->users()->exists()) {
            return redirect()->route('user-roles.index')->with('error', 'Tidak dapat menghapus Role karena masih digunakan oleh User.');
        }

        // Detach semua permissions terlebih dahulu
        $user_role->permissions()->detach();

        // Hapus Role
        $user_role->delete();

        return redirect()->route('user-roles.index')->with('success', 'Role berhasil dihapus!');
    }
}
