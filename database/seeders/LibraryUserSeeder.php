<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class LibraryUserSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil role ID
        $roles = Role::pluck('id', 'name');

        // buat helper kecil
        $makeUser = function ($name, $email, $phone, $roleName) use ($roles) {
            $roleId = $roles[$roleName] ?? null;

            if (!$roleId) {
                $this->command->warn("⚠️ Role {$roleName} belum ada, dilewati.");
                return;
            }

            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'phone' => $phone,
                    'role_id' => $roleId,
                ]
            );
        };

        // --- akun utama ---
        $makeUser('System Admin', 'super.admin@library.com', '0811000000', 'SUPER_ADMIN');
        $makeUser('Dr. R. Director', 'director@library.com', '0811000001', 'LIBRARY_DIRECTOR');
        $makeUser('Manager Operasi', 'manager@library.com', '0811000002', 'LIBRARY_MANAGER');
        $makeUser('Staff Sirkulasi', 'staff.circ@library.com', '0811000003', 'CIRCULATION_STAFF');
        $makeUser('Staff Keuangan', 'staff.finance@library.com', '0811000004', 'FINANCE_STAFF');
        $makeUser('Rafa Basic Member', 'rafa@member.com', '0811000005', 'BASIC_MEMBER');
        $makeUser('Emmanuel Premium Member', 'nuel@member.com', '0811000006', 'PREMIUM_MEMBER');

        $this->command->info('✅ LibraryUserSeeder selesai — semua user dibuat / diperbarui.');
    }
}
