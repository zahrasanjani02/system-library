<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // PENTING: Pastikan Model User sudah di-import
use App\Models\Role; // PENTING: Pastikan Model Role sudah di-import
use Illuminate\Support\Facades\Hash;

class LibraryUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil Role ID yang sudah di-seed sebelumnya
        $roles = Role::pluck('id', 'name');

        $adminId = $roles['SUPER_ADMIN'] ?? null;
        $directorId = $roles['LIBRARY_DIRECTOR'] ?? null;
        $managerId = $roles['LIBRARY_MANAGER'] ?? null;
        $circStaffId = $roles['CIRCULATION_STAFF'] ?? null;
        $financeStaffId = $roles['FINANCE_STAFF'] ?? null;
        $basicMemberId = $roles['BASIC_MEMBER'] ?? null;

        // --- 2. Create Core Staff Accounts ---

        // SUPER_ADMIN (Full System Access)
        User::create([
            'name' => 'System Admin',
            'email' => 'super.admin@library.com',
            'password' => Hash::make('password'),
            'phone' => '0811000000',
            'role_id' => $adminId,
        ]);

        // LIBRARY_DIRECTOR (Laporan & Approval)
        User::create([
            'name' => 'Dr. R. Director',
            'email' => 'director@library.com',
            'password' => Hash::make('password'),
            'phone' => '0811000001',
            'role_id' => $directorId,
        ]);
        
        // LIBRARY_MANAGER (Operasional)
        User::create([
            'name' => 'Manager Operasi',
            'email' => 'manager@library.com',
            'password' => Hash::make('password'),
            'phone' => '0811000002',
            'role_id' => $managerId,
        ]);

        // --- 3. Create Specific Staff Accounts ---

        // CIRCULATION_STAFF (Peminjaman/Pengembalian)
        User::create([
            'name' => 'Staff Sirkulasi',
            'email' => 'staff.circ@library.com',
            'password' => Hash::make('password'),
            'phone' => '0811000003',
            'role_id' => $circStaffId,
        ]);
        
        // FINANCE_STAFF (Denda/Pembayaran)
        User::create([
            'name' => 'Staff Keuangan',
            'email' => 'staff.finance@library.com',
            'password' => Hash::make('password'),
            'phone' => '0811000004',
            'role_id' => $financeStaffId,
        ]);

        // --- 4. Create Member Accounts ---

        // BASIC_MEMBER (Akun Uji Coba Member)
        User::create([
            'name' => 'Rafa Basic Member',
            'email' => 'rafa@member.com',
            'password' => Hash::make('password'),
            'phone' => '0811000005',
            'role_id' => $basicMemberId,
        ]);
        
        // PREMIUM_MEMBER (Contoh akun member lain)
        User::create([
            'name' => 'Emmanuel Premium Member',
            'email' => 'nuel@member.com',
            'password' => Hash::make('password'),
            'phone' => '0811000006',
            'role_id' => $roles['PREMIUM_MEMBER'] ?? null,
        ]);
    }
}