<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Loan;
use App\Models\MembershipType;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('membershipType')->orderBy('name')->paginate(10);
        $loans = Loan::with('member', 'book')->latest()->get();

        return view('members.index', compact('members', 'loans'));
    }


    public function create()
    {
        // Ambil semua tipe keanggotaan dari database
        $types = MembershipType::orderBy('name')->get();
        return view('members.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'membership_type_id' => 'required|exists:membership_types,id',
            'notes' => 'nullable|string'
        ]);

        // Ambil tipe keanggotaan
        $type = MembershipType::find($validated['membership_type_id']);

        // Set nilai otomatis
        $validated['membership_start'] = now();
        $validated['membership_end'] = Carbon::parse($validated['membership_start'])->addYear();
        $validated['status'] = 'Active';
        $validated['borrow_limit'] = $type->borrow_limit ?? 3;

        // Simpan anggota
        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Anggota baru berhasil ditambahkan!');
    }

    public function edit(Member $member)
    {
        // Ambil semua tipe untuk dropdown
        $types = MembershipType::orderBy('name')->get();
        return view('members.edit', compact('member', 'types'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'membership_type_id' => 'required|exists:membership_types,id',
            'notes' => 'nullable|string',
            'status' => 'required|string', // tambahkan ini agar ikut divalidasi
        ]);

        // Ambil tipe keanggotaan
        $type = MembershipType::find($validated['membership_type_id']);

        // Update nilai otomatis sesuai tipe baru
        $validated['borrow_limit'] = $type->borrow_limit ?? $member->borrow_limit;
        $validated['membership_start'] = $member->membership_start ?? now();
        $validated['membership_end'] = Carbon::parse($validated['membership_start'])->addYear();

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function show(Member $member)
    {
        $member->load('membershipType', 'loans.bookItem.book');
        return view('members.show', compact('member'));
    }



    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus!');
    }
}
