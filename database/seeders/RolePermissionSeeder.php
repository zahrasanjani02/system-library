<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- 0. Pastikan Semua Role & Permission Dibuat Dulu ---
        $roleNames = [
            'SUPER_ADMIN',
            'LIBRARY_DIRECTOR',
            'LIBRARY_MANAGER',
            'CIRCULATION_STAFF',
            'CATALOGING_STAFF',
            'ACQUISITION_STAFF',
            'REFERENCE_LIBRARIAN',
            'FINANCE_STAFF',
            'BASIC_MEMBER',
            'PREMIUM_MEMBER',
            'STUDENT_MEMBER',
            'GUEST_MEMBER',
        ];

        foreach ($roleNames as $name) {
            Role::firstOrCreate(['name' => $name]);
        }

        $permissionNames = [
            // book.*
            'book.create.books',
            'book.read.books',
            'book.update.books',
            'book.delete.books',
            'book.create.book_item',
            'book.read.book_item',
            'book.update.book_item',
            'book.delete.book_item',
            'book.manage.authors',
            'book.manage.publishers',
            'book.manage.categories',

            // member.*
            'member.create.members',
            'member.read.members',
            'member.update.members',
            'member.delete.members',
            'member.read.own_profile',
            'member.update.own_profile',
            'member.manage.membership_types',

            // circulation.*
            'circulation.create.loans',
            'circulation.read.loans',
            'circulation.update.loans',
            'circulation.return.loans',
            'circulation.read.own_loans',
            'circulation.extend.own_loans',

            // reservation.*
            'reservation.create.reservations',
            'reservation.read.reservations',
            'reservation.update.reservations',
            'reservation.cancel.reservations',
            'reservation.create.own_reservations',
            'reservation.read.own_reservations',
            'reservation.cancel.own_reservations',

            // fine.*
            'fine.create.fines',
            'fine.read.fines',
            'fine.process.payemnts',
            'fine.waive.fines',
            'fine.read.own_fines',
            'fine.pay.own_fines',

            // report.*
            'report.read.circulation_reports',
            'report.read.member_reports',
            'report.read.collection_reports',
            'report.read.financial_reports',
            'report.export.reports',
            'report.export.financial_reports',

            // system.*
            'system.manage.roles',
            'system.manage.users',
            'system.view.audit_logs',
            'system.manage.location',
        ];

        foreach ($permissionNames as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // --- 1. Ambil Semua Data yang Dibutuhkan ---
        $roles = Role::pluck('id', 'name');
        $permissions = Permission::pluck('id', 'name');
        $allPermissionIds = $permissions->values()->all(); // Ambil semua ID Permission

        // --- 2. Fungsi Helper untuk Mengambil ID Permission ---
        // Fungsi ini akan mencari ID permission berdasarkan nama yang diberikan
        $getIds = function (array $names) use ($permissions): array {
            return $permissions->only($names)->values()->all();
        };

        // --- 3. Mapping Core Roles ---

        // 3a. SUPER_ADMIN: ALL PERMISSIONS (*) [cite: 2336]
        $superAdminRole = Role::find($roles['SUPER_ADMIN']);
        $superAdminRole->permissions()->sync($allPermissionIds);

        // 3b. LIBRARY_DIRECTOR [cite: 2338]
        $directorPermissions = $getIds([
            // book.* (disederhanakan, asumsikan semua di-seed)
            'book.create.books',
            'book.read.books',
            'book.update.books',
            'book.delete.books',
            'book.create.book_item',
            'book.read.book_item',
            'book.update.book_item',
            'book.delete.book_item',
            'book.manage.authors',
            'book.manage.publishers',
            'book.manage.categories',

            // member.* (semua member management)
            'member.create.members',
            'member.read.members',
            'member.update.members',
            'member.delete.members',
            'member.read.own_profile',
            'member.update.own_profile',
            'member.manage.membership_types',

            // circulation.* (semua circulation)
            'circulation.create.loans',
            'circulation.read.loans',
            'circulation.update.loans',
            'circulation.return.loans',
            'circulation.read.own_loans',
            'circulation.extend.own_loans',

            // reservation.* (semua reservation)
            'reservation.create.reservations',
            'reservation.read.reservations',
            'reservation.update.reservations',
            'reservation.cancel.reservations',
            'reservation.create.own_reservations',
            'reservation.read.own_reservations',
            'reservation.cancel.own_reservations',
            'reservation.confirm.reservations',
            'reservation.fulfill.reservations',
            'reservation.delete.reservations',

            // fine.* (semua fine management)
            'fine.create.fines',
            'fine.read.fines',
            'fine.process.payemnts',
            'fine.waive.fines',
            'fine.read.own_fines',
            'fine.pay.own_fines',

            // report.* (semua report)
            'report.read.circulation_reports',
            'report.read.member_reports',
            'report.read.collection_reports',
            'report.read.financial_reports',
            'report.export.reports',
            'report.export.financial_reports',

            // system specific
            'system.view.audit_logs',
            'system.manage.location'
        ]);
        Role::find($roles['LIBRARY_DIRECTOR'])->permissions()->sync($directorPermissions);

        // 3c. LIBRARY_MANAGER [cite: 2340]
        $managerPermissions = $getIds([
            // book.*
            'book.create.books',
            'book.read.books',
            'book.update.books',
            'book.delete.books',
            'book.create.book_item',
            'book.read.book_item',
            'book.update.book_item',
            'book.delete.book_item',
            'book.manage.authors',
            'book.manage.publishers',
            'book.manage.categories',

            // member.create, read, update
            'member.create.members',
            'member.read.members',
            'member.update.members',

            // circulation.*
            'circulation.create.loans',
            'circulation.read.loans',
            'circulation.update.loans',
            'circulation.return.loans',
            'circulation.read.own_loans',
            'circulation.extend.own_loans',

            // reservation.*
            'reservation.create.reservations',
            'reservation.read.reservations',
            'reservation.update.reservations',
            'reservation.cancel.reservations',
            'reservation.create.own_reservations',
            'reservation.read.own_reservations',
            'reservation.cancel.own_reservations',
            'reservation.confirm.reservations',
            'reservation.fulfill.reservations',
            'reservation.delete.reservations',


            // fine.create, read, process, waive
            'fine.create.fines',
            'fine.read.fines',
            'fine.process.payemnts',
            'fine.waive.fines',

            // report.read.*, report.export.*
            'report.read.circulation_reports',
            'report.read.member_reports',
            'report.read.collection_reports',
            'report.read.financial_reports',
            'report.export.reports',
            'report.export.financial_reports',

            'system.manage.location'
        ]);
        Role::find($roles['LIBRARY_MANAGER'])->permissions()->sync($managerPermissions);


        // --- 4. Mapping Staff Roles ---

        // 4a. CIRCULATION_STAFF [cite: 2342]
        $circulationPermissions = $getIds([
            'book.read.books',
            'book.read.book_item',
            'book.update.book_item',
            'member.create.members',
            'member.read.members',
            'member.update.members',
            'circulation.create.loans',
            'circulation.read.loans',
            'circulation.update.loans',
            'circulation.return.loans',
            'reservation.create.reservations',
            'reservation.read.reservations',
            'reservation.update.reservations',
            'reservation.cancel.reservations',
            'fine.create.fines',
            'fine.read.fines',
            'fine.process.payemnts',
            'report.read.circulation_reports',
            'reservation.confirm.reservations',
            'reservation.fulfill.reservations',

        ]);
        Role::find($roles['CIRCULATION_STAFF'])->permissions()->sync($circulationPermissions);

        // 4b. CATALOGING_STAFF [cite: 2344]
        $catalogingPermissions = $getIds([
            // book.*
            'book.create.books',
            'book.read.books',
            'book.update.books',
            'book.delete.books',
            'book.create.book_item',
            'book.read.book_item',
            'book.update.book_item',
            'book.delete.book_item',
            'book.manage.authors',
            'book.manage.publishers',
            'book.manage.categories',
            'report.read.collection_reports',
        ]);
        Role::find($roles['CATALOGING_STAFF'])->permissions()->sync($catalogingPermissions);

        // 4c. ACQUISITION_STAFF [cite: 2346]
        $acquisitionPermissions = $getIds([
            'book.create.book_item',
            'book.read.books',
            'book.update.book_item',
            'book.read.book_item',
            'book.manage.authors',
            'book.manage.publishers',
            'book.manage.categories',
            'report.read.collection_reports',
        ]);
        Role::find($roles['ACQUISITION_STAFF'])->permissions()->sync($acquisitionPermissions);

        // 4d. REFERENCE_LIBRARIAN [cite: 2348]
        $referencePermissions = $getIds([
            'book.read.books',
            'book.read.book_item',
            'book.manage.authors',
            'book.manage.publishers',
            'book.manage.categories', // part of book.read.*
            'member.read.members',
            'circulation.read.loans',
            'reservation.read.reservations',
        ]);
        Role::find($roles['REFERENCE_LIBRARIAN'])->permissions()->sync($referencePermissions);

        // 4e. FINANCE_STAFF [cite: 2350]
        $financePermissions = $getIds([
            // fine.*
            'fine.create.fines',
            'fine.read.fines',
            'fine.process.payments',
            'fine.waive.fines',
            'fine.read.own_fines',
            'fine.pay.own_fines',
            'report.read.financial_reports',
            'report.export.financial_reports',
            'member.read.members',
        ]);
        Role::find($roles['FINANCE_STAFF'])->permissions()->sync($financePermissions);


        // --- 5. Mapping Member Roles ---

        // 5a. BASIC_MEMBER [cite: 2352]
        $basicPermissions = $getIds([
            'book.read.books',
            'book.read.book_item',
            'member.read.own_profile',
            'member.update.own_profile',
            'circulation.read.own_loans',
            'circulation.extend.own_loans',
            'reservation.create.own_reservations',
            'reservation.read.own_reservations',
            'reservation.cancel.own_reservations',
            'fine.read.own_fines',
            'fine.pay.own_fines',
        ]);
        Role::find($roles['BASIC_MEMBER'])->permissions()->sync($basicPermissions);

        // 5b. PREMIUM_MEMBER & 5c. STUDENT_MEMBER
        // Keduanya mewarisi BASIC_MEMBER dan butuh permission tambahan/privilege
        $premiumRole = Role::find($roles['PREMIUM_MEMBER']);
        $premiumRole->permissions()->sync($basicPermissions); // Inherit Basic [cite: 2354]
        // Tambahkan logic privilege premium jika sudah ada permissionnya

        $studentRole = Role::find($roles['STUDENT_MEMBER']);
        $studentRole->permissions()->sync($basicPermissions); // Inherit Basic [cite: 2356]
        // Tambahkan logic permission khusus akademik jika sudah ada permissionnya

        // 5d. GUEST_MEMBER [cite: 2358]
        $guestPermissions = $getIds([
            'book.read.books',
            'member.read.own_profile',
        ]);
        Role::find($roles['GUEST_MEMBER'])->permissions()->sync($guestPermissions);
    }
}