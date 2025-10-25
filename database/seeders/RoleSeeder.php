<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role; // PENTING: Pastikan Model Role sudah di-import

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            // System Roles (Core)
            [
                'name' => 'SUPER_ADMIN', 
                'display_name' => 'System Administrator', 
                // PERBAIKAN: [cite_start] dihilangkan di sini dan penanda sitasi dihilangkan dari deskripsi.
                'description' => 'Akses penuh ke seluruh sistem, tidak dapat dihapus/dimodifikasi, dan hanya diberikan ke administrator sistem.', 
                'is_active' => true
            ],
            [
                'name' => 'LIBRARY_DIRECTOR', 
                'display_name' => 'Library Director', 
                'description' => 'Akses hampir penuh kecuali system settings, dapat melihat semua laporan dan analytics, dan approval untuk keputusan penting.', 
                'is_active' => true
            ],
            [
                'name' => 'LIBRARY_MANAGER', 
                'display_name' => 'Library Manager', 
                'description' => 'Mengelola operasional perpustakaan, akses ke semua modul operasional, dan tidak bisa mengubah system settings.', 
                'is_active' => true
            ],

            // Staff Roles
            [
                'name' => 'CIRCULATION_STAFF', 
                'display_name' => 'Circulation Staff', 
                'description' => 'Menangani peminjaman dan pengembalian, registrasi member baru, dan mengelola reservasi.', 
                'is_active' => true
            ],
            [
                'name' => 'CATALOGING_STAFF', 
                'display_name' => 'Cataloging Staff', 
                'description' => 'Mengelola data bibliografi, input buku baru, dan update informasi koleksi.', 
                'is_active' => true
            ],
            [
                'name' => 'ACQUISITION_STAFF', 
                'display_name' => 'Acquisition Staff', 
                'description' => 'Mengelola pengadaan buku, update status item, dan inventory management.', 
                'is_active' => true
            ],
            [
                'name' => 'REFERENCE_LIBRARIAN', 
                'display_name' => 'Reference Librarian', 
                'description' => 'Assist members, read-only access ke catalog, dan dapat membuat rekomendasi.', 
                'is_active' => true
            ],
            [
                'name' => 'FINANCE_STAFF', 
                'display_name' => 'Finance Staff', 
                'description' => 'Mengelola denda dan pembayaran, generate laporan keuangan, dan waive atau adjust denda.', 
                'is_active' => true
            ],

            // Member Roles
            [
                'name' => 'BASIC_MEMBER', 
                'display_name' => 'Basic Member', 
                'description' => 'Member biasa dengan akses standar, pinjam buku sesuai limit, dan reservasi terbatas.', 
                'is_active' => true
            ],
            [
                'name' => 'PREMIUM_MEMBER', 
                'display_name' => 'Premium Member', 
                'description' => 'Member dengan privilege tambahan, limit pinjaman lebih tinggi, dan prioritas reservasi.', 
                'is_active' => true
            ],
            [
                'name' => 'STUDENT_MEMBER', 
                'display_name' => 'Student Member', 
                'description' => 'Member mahasiswa, extended loan period untuk textbook, dan discount atau waive untuk denda tertentu.', 
                'is_active' => true
            ],
            [
                'name' => 'GUEST_MEMBER', 
                'display_name' => 'Guest Member', 
                'description' => 'Akses terbatas, hanya bisa browsing catalog, dan tidak bisa meminjam.', 
                'is_active' => true
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}