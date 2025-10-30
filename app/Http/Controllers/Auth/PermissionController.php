<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Menampilkan daftar permission.
     */
    public function index()
    {
        // Ambil semua data permission
        $permissions = Permission::select('id', 'name', 'display_name', 'description', 'created_at')->get();

        // Kirim data ke view
        return view('permissions.index', compact('permissions'));
    }

    /**
     * Menampilkan form untuk menambah permission baru.
     */
    public function create()
    {
        return view('permissions.create');
    }

    /**
     * Menyimpan permission baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        Permission::create([
            'name' => $request->name,
            'guard_name' => 'web',
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail permission.
     */
    public function show($id)
    {
        $permission = Permission::findOrFail($id);
        return view('permissions.show', compact('permission'));
    }

    /**
     * Menampilkan form edit permission.
     */
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('permissions.edit', compact('permission'));
    }

    /**
     * Update permission yang ada.
     */
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        $permission->update([
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil diperbarui.');
    }

    /**
     * Hapus permission.
     */
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil dihapus.');
    }
}
