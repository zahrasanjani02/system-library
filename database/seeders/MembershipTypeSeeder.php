<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipTypeSeeder extends Seeder
{
    /**
     * Jalankan seeder database.
     */
    public function run(): void
    {
        DB::table('membership_types')->insert([
            [
                'name' => 'Basic',
                'description' => 'Anggota reguler dengan akses umum perpustakaan.',
                'borrow_limit' => 5,
                'borrow_duration' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Student',
                'description' => 'Mahasiswa/pelajar aktif di institusi pendidikan.',
                'borrow_limit' => 7,
                'borrow_duration' => 14,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Premium',
                'description' => 'Anggota prioritas dengan akses tambahan.',
                'borrow_limit' => 10,
                'borrow_duration' => 21,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Staff',
                'description' => 'Pegawai atau dosen internal institusi.',
                'borrow_limit' => 15,
                'borrow_duration' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Guest',
                'description' => 'Pengunjung sementara tanpa hak pinjam fisik.',
                'borrow_limit' => 0,
                'borrow_duration' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
