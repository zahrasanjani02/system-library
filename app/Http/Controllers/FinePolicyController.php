<?php
namespace App\Http\Controllers;

use App\Models\FinePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinePolicyController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk melihat kebijakan denda.');
        }

        $finePolicies = FinePolicy::all();
        return view('fine_policies.index', compact('finePolicies'));
    }

    public function create()
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk membuat kebijakan denda.');
        }

        return view('fine_policies.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk menambahkan kebijakan denda.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fine_per_day' => 'required|numeric|min:0',
            'max_fine' => 'nullable|numeric|min:0',
            'grace_period_days' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        FinePolicy::create($validated);

        return redirect()->route('fine_policies.index')->with('success', 'Kebijakan denda berhasil ditambahkan!');
    }

    public function edit(FinePolicy $finePolicy)
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit kebijakan denda.');
        }

        return view('fine_policies.edit', compact('finePolicy'));
    }

    public function show(FinePolicy $finePolicy)
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk melihat detail kebijakan denda.');
        }

        return view('fine_policies.show', compact('finePolicy'));
    }


    public function update(Request $request, FinePolicy $finePolicy)
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui kebijakan denda.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fine_per_day' => 'required|numeric|min:0',
            'max_fine' => 'nullable|numeric|min:0',
            'grace_period_days' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        $finePolicy->update($validated);

        return redirect()->route('fine_policies.index')->with('success', 'Kebijakan denda berhasil diperbarui!');
    }

    public function destroy(FinePolicy $finePolicy)
    {
        if (!Auth::user()->hasPermission('system.manage.settings')) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus kebijakan denda.');
        }

        $finePolicy->delete();
        return redirect()->route('fine_policies.index')->with('success', 'Kebijakan denda berhasil dihapus!');
    }
}
