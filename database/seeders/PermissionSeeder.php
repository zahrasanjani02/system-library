<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Jalankan database seeder untuk permissions.
     */
    public function run(): void
    {
        $permissionData = [
            ['name' => 'book.create.books', 'display_name' => 'Tambah Data Buku Baru', 'description' => 'Tambah data buku baru'],
            ['name' => 'book.read.books', 'display_name' => 'Lihat Data Buku', 'description' => 'Lihat data buku'],
            ['name' => 'book.update.books', 'display_name' => 'Edit Informasi Buku', 'description' => 'Edit informasi buku'],
            ['name' => 'book.delete.books', 'display_name' => 'Hapus Data Buku', 'description' => 'Hapus data buku'],
            ['name' => 'book.create.book_item', 'display_name' => 'Tambah Copy/Item Buku', 'description' => 'Tambah copy/item buku'],
            ['name' => 'book.read.book_item', 'display_name' => 'Lihat Data Item', 'description' => 'Lihat data item'],
            ['name' => 'book.update.book_item', 'display_name' => 'Update Status Item', 'description' => 'Update status item'],
            ['name' => 'book.delete.book_item', 'display_name' => 'Hapus Item Buku', 'description' => 'Hapus item buku'],
            ['name' => 'book.manage.authors', 'display_name' => 'Kelola Data Author', 'description' => 'Kelola data author'],
            ['name' => 'book.manage.publishers', 'display_name' => 'Kelola Data Publisher', 'description' => 'Kelola data publisher'],
            ['name' => 'book.manage.categories', 'display_name' => 'Kelola Kategori', 'description' => 'Kelola kategori'],
            // --- 2. Member Management Permission ---
            ['name' => 'member.create.members', 'display_name' => 'Registrasi Member Baru', 'description' => 'Registrasi member baru'],
            ['name' => 'member.read.members', 'display_name' => 'Lihat Data Member', 'description' => 'Lihat data member'],
            ['name' => 'member.update.members', 'display_name' => 'Edit Data Member', 'description' => 'Edit data member'],
            ['name' => 'member.delete.members', 'display_name' => 'Hapus/Deactivate Member', 'description' => 'Hapus/deactivate member'],
            ['name' => 'member.read.own_profile', 'display_name' => 'Lihat Profil Sendiri', 'description' => 'Lihat profil sendiri'],
            ['name' => 'member.update.own_profile', 'display_name' => 'Edit Profil Sendiri', 'description' => 'Edit profil sendiri'],
            ['name' => 'member.manage.membership_types', 'display_name' => 'Kelola Tipe Membership', 'description' => 'Kelola tipe membership'],

            // --- 3. Circulation Permission ---
            ['name' => 'circulation.create.loans', 'display_name' => 'Proses Peminjaman', 'description' => 'Proses peminjaman'],
            ['name' => 'circulation.read.loans', 'display_name' => 'Lihat Data Peminjaman', 'description' => 'Lihat data peminjaman'],
            ['name' => 'circulation.update.loans', 'display_name' => 'Extend/Renew Peminjaman', 'description' => 'Extend/renew peminjaman'],
            ['name' => 'circulation.return.loans', 'display_name' => 'Proses Pengembalian', 'description' => 'Proses pengembalian'],
            ['name' => 'circulation.read.own_loans', 'display_name' => 'Lihat Pinjaman Sendiri', 'description' => 'Lihat pinjaman sendiri'],
            ['name' => 'circulation.extend.own_loans', 'display_name' => 'Extend Pinjaman Sendiri', 'description' => 'Extend pinjaman sendiri'],

            // --- 4. Reservation Permission ---
            ['name' => 'reservation.create.reservations', 'display_name' => 'Buat Reservasi (Staff)', 'description' => 'Buat reservasi'],
            ['name' => 'reservation.read.reservations', 'display_name' => 'Lihat Data Reservasi (Staff)', 'description' => 'Lihat data reservasi'],
            ['name' => 'reservation.update.reservations', 'display_name' => 'Update Status Reservasi', 'description' => 'Update status reservasi'],
            ['name' => 'reservation.cancel.reservations', 'display_name' => 'Batalkan Reservasi (Staff)', 'description' => 'Batalkan reservasi'],
            ['name' => 'reservation.create.own_reservations', 'display_name' => 'Buat Reservasi Sendiri', 'description' => 'Buat reservasi sendiri'],
            ['name' => 'reservation.read.own_reservations', 'display_name' => 'Lihat Reservasi Sendiri', 'description' => 'Lihat reservasi sendiri'],
            ['name' => 'reservation.cancel.own_reservations', 'display_name' => 'Batalkan Reservasi Sendiri', 'description' => 'Batalkan reservasi sendiri'],

            // --- 5. Fine Management Permission ---
            ['name' => 'fine.create.fines', 'display_name' => 'Charge Denda', 'description' => 'Charge denda'],
            ['name' => 'fine.read.fines', 'display_name' => 'Lihat Data Denda', 'description' => 'Lihat data denda'],
            ['name' => 'fine.process.payments', 'display_name' => 'Proses Pembayaran Denda', 'description' => 'Proses pembayaran'],
            ['name' => 'fine.waive.fines', 'display_name' => 'Waive/Hapus Denda', 'description' => 'Waive/hapus denda'],
            ['name' => 'fine.read.own_fines', 'display_name' => 'Lihat Denda Sendiri', 'description' => 'Lihat denda sendiri'],
            ['name' => 'fine.pay.own_fines', 'display_name' => 'Bayar Denda Sendiri', 'description' => 'Bayar denda sendiri'],

            // --- 6. Report & Analytics Permission ---
            ['name' => 'report.read.circulation_reports', 'display_name' => 'Laporan Sirkulasi (Read)', 'description' => 'Laporan sirkulasi'],
            ['name' => 'report.read.member_reports', 'display_name' => 'Laporan Keanggotaan (Read)', 'description' => 'Laporan keanggotaan'],
            ['name' => 'report.read.collection_reports', 'display_name' => 'Laporan Koleksi (Read)', 'description' => 'Laporan koleksi'],
            ['name' => 'report.read.financial_reports', 'display_name' => 'Laporan Keuangan (Read)', 'description' => 'Laporan keuangan'],
            ['name' => 'report.export.reports', 'display_name' => 'Export Laporan Umum', 'description' => 'Export laporan'],
            ['name' => 'report.export.financial_reports', 'display_name' => 'Export Laporan Keuangan', 'description' => 'Export laporan keuangan'],

            // --- 7. System Permission ---
            ['name' => 'system.manage.users', 'display_name' => 'Kelola User Accounts', 'description' => 'Kelola user accounts'],
            ['name' => 'system.manage.roles', 'display_name' => 'Kelola Roles', 'description' => 'Kelola roles'],
            ['name' => 'system.manage.permissions', 'display_name' => 'Kelola Permissions', 'description' => 'Kelola permissions'],
            ['name' => 'system.manage.settings', 'display_name' => 'System Configuration', 'description' => 'System configuration'],
            ['name' => 'system.view.audit_logs', 'display_name' => 'Lihat Audit Trail', 'description' => 'Lihat audit trail'],
            ['name' => 'system.manage.location', 'display_name' => 'Kelola Lokasi/Cabang', 'description' => 'Kelola lokasi/cabang'],
        ];

        foreach ($permissionData as $data) {
            Permission::updateOrCreate(
                ['name' => $data['name'], 'guard_name' => 'web'],
                $data
            );
        }

        $this->command->info('✅ PermissionSeeder selesai — berhasil dibuat/diupdate.');
    }
}