<?php

namespace App\Http\Controllers;

use App\Models\MembershipType;
use Illuminate\Http\Request;

class MembershipTypeController extends Controller
{
    // Menampilkan semua tipe keanggotaan
    public function index()
    {
        $membershipTypes = \App\Models\MembershipType::orderBy('name', 'asc')->get();
        return view('membership_types.index', compact('membershipTypes'));
    }


    // Form tambah tipe
    public function create()
    {
        return view('membership_types.create');
    }

    // Simpan tipe baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:membership_types,name',
            'description' => 'nullable|string',
            'borrow_limit' => 'required|integer|min:1',
            'borrow_duration' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
        ]);

        MembershipType::create($validated);

        return redirect()->route('membership-types.index')
                         ->with('success', 'Tipe keanggotaan baru berhasil ditambahkan!');
    }

    // Form edit
    public function edit(MembershipType $membershipType)
    {
        return view('membership_types.edit', [
            'membership_type' => $membershipType
        ]);
    }


    // Update tipe keanggotaan
    public function update(Request $request, MembershipType $membershipType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:membership_types,name,' . $membershipType->id,
            'description' => 'nullable|string',
            'borrow_limit' => 'required|integer|min:1',
            'borrow_duration' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
        ]);

        $membershipType->update($validated);

        return redirect()->route('membership-types.index')
                         ->with('success', 'Tipe keanggotaan berhasil diperbarui!');
    }

    // Hapus tipe keanggotaan
    public function destroy(MembershipType $membershipType)
    {
        $membershipType->delete();

        return redirect()->route('membership-types.index')
                         ->with('success', 'Tipe keanggotaan berhasil dihapus!');
    }
}
