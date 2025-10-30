<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat Admin User
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@library.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Buat Member User
        $member = User::create([
            'name' => 'zahrasanjani',
            'email' => 'member@library.com',
            'password' => Hash::make('password123'),
            'phone' => '08987654321',
            'email_verified_at' => now(),
        ]);
        $member->assignRole('member');

        // Buat Member di tabel members (jika diperlukan)
        \App\Models\Member::create([
            'user_id' => $member->id,
            'name' => 'zahrasajani',
            'email' => 'member@library.com',
            'phone' => '08987654321',
            'status' => 'Active',
        ]);
    }
}