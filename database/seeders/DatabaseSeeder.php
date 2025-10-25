<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggilan ke seeder RBAC (WAJIB berurutan)
        $this->call([
            RoleSeeder::class,           // 1. Membuat semua Role (SUPER_ADMIN, CIRCULATION_STAFF, dll.)
            PermissionSeeder::class,     // 2. Membuat semua Permission (book.create.books, fine.waive.fines, dll.)
            RolePermissionSeeder::class, // 3. Melakukan Mapping Role <-> Permission
            LibraryUserSeeder::class,    // 4. Membuat User Admin/Staff/Member dan meng-assign Role
            PublisherSeeder::class,
            CategorySeeder::class,
            AuthorSeeder::class,
            BookSeeder::class,
            BookItemSeeder::class,
            
            // NOTE: Jika Anda memiliki seeder untuk data ERD lain (Books, Categories, dll.), 
            // tambahkan di bawah LibraryUserSeeder::class.
        ]);
    }
}