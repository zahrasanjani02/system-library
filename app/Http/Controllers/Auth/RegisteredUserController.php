<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role; // Import Model Role untuk mencari Role ID
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Field 'role' tidak divariasi karena akan di-assign secara otomatis
        ]);

        // 1. Cari Role 'BASIC_MEMBER'
        $basicMemberRole = Role::where('name', 'BASIC_MEMBER')->first();

        if (!$basicMemberRole) {
            // Ini adalah pesan error yang bagus jika seeder Role belum dijalankan
            abort(500, 'Basic Member Role is not found in the database. Please run seeders.');
        }

        // 2. Buat User baru dengan role_id yang sudah ditemukan
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $basicMemberRole->id, // <-- Role ID di-assign di sini
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}