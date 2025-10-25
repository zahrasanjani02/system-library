<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // --- 1. Book Management Permission ---
            ['name' => 'book.create.books', 'display_name' => 'Tambah Data Buku Baru', 'group' => 'book', 'description' => 'Tambah data buku baru'],
            ['name' => 'book.read.books', 'display_name' => 'Lihat Data Buku', 'group' => 'book', 'description' => 'Lihat data buku'],
            ['name' => 'book.update.books', 'display_name' => 'Edit Informasi Buku', 'group' => 'book', 'description' => 'Edit informasi buku'],
            ['name' => 'book.delete.books', 'display_name' => 'Hapus Data Buku', 'group' => 'book', 'description' => 'Hapus data buku'],
            ['name' => 'book.create.book_item', 'display_name' => 'Tambah Copy/Item Buku', 'group' => 'book', 'description' => 'Tambah copy/item buku'],
            ['name' => 'book.read.book_item', 'display_name' => 'Lihat Data Item', 'group' => 'book', 'description' => 'Lihat data item'],
            ['name' => 'book.update.book_item', 'display_name' => 'Update Status Item', 'group' => 'book', 'description' => 'Update status item'],
            ['name' => 'book.delete.book_item', 'display_name' => 'Hapus Item Buku', 'group' => 'book', 'description' => 'Hapus item buku'],
            ['name' => 'book.manage.authors', 'display_name' => 'Kelola Data Author', 'group' => 'book', 'description' => 'Kelola data author'],
            ['name' => 'book.manage.publishers', 'display_name' => 'Kelola Data Publisher', 'group' => 'book', 'description' => 'Kelola data publisher'],
            ['name' => 'book.manage.categories', 'display_name' => 'Kelola Kategori', 'group' => 'book', 'description' => 'Kelola kategori'],

            // --- 2. Member Management Permission ---
            ['name' => 'member.create.members', 'display_name' => 'Registrasi Member Baru', 'group' => 'member', 'description' => 'Registrasi member baru'],
            ['name' => 'member.read.members', 'display_name' => 'Lihat Data Member', 'group' => 'member', 'description' => 'Lihat data member'],
            ['name' => 'member.update.members', 'display_name' => 'Edit Data Member', 'group' => 'member', 'description' => 'Edit data member'],
            ['name' => 'member.delete.members', 'display_name' => 'Hapus/Deactivate Member', 'group' => 'member', 'description' => 'Hapus/deactivate member'],
            ['name' => 'member.read.own_profile', 'display_name' => 'Lihat Profil Sendiri', 'group' => 'member', 'description' => 'Lihat profil sendiri'],
            ['name' => 'member.update.own_profile', 'display_name' => 'Edit Profil Sendiri', 'group' => 'member', 'description' => 'Edit profil sendiri'],
            ['name' => 'member.manage.membership_types', 'display_name' => 'Kelola Tipe Membership', 'group' => 'member', 'description' => 'Kelola tipe membership'],

            // --- 3. Circulation Permission ---
            ['name' => 'circulation.create.loans', 'display_name' => 'Proses Peminjaman', 'group' => 'circulation', 'description' => 'Proses peminjaman'],
            ['name' => 'circulation.read.loans', 'display_name' => 'Lihat Data Peminjaman', 'group' => 'circulation', 'description' => 'Lihat data peminjaman'],
            ['name' => 'circulation.update.loans', 'display_name' => 'Extend/Renew Peminjaman', 'group' => 'circulation', 'description' => 'Extend/renew peminjaman'],
            ['name' => 'circulation.return.loans', 'display_name' => 'Proses Pengembalian', 'group' => 'circulation', 'description' => 'Proses pengembalian'],
            ['name' => 'circulation.read.own_loans', 'display_name' => 'Lihat Pinjaman Sendiri', 'group' => 'circulation', 'description' => 'Lihat pinjaman sendiri'],
            ['name' => 'circulation.extend.own_loans', 'display_name' => 'Extend Pinjaman Sendiri', 'group' => 'circulation', 'description' => 'Extend pinjaman sendiri'],

            // --- 4. Reservation Permission ---
            ['name' => 'reservation.create.reservations', 'display_name' => 'Buat Reservasi (Staff)', 'group' => 'reservation', 'description' => 'Buat reservasi'],
            ['name' => 'reservation.read.reservations', 'display_name' => 'Lihat Data Reservasi (Staff)', 'group' => 'reservation', 'description' => 'Lihat data reservasi'],
            ['name' => 'reservation.update.reservations', 'display_name' => 'Update Status Reservasi', 'group' => 'reservation', 'description' => 'Update status reservasi'],
            ['name' => 'reservation.cancel.reservations', 'display_name' => 'Batalkan Reservasi (Staff)', 'group' => 'reservation', 'description' => 'Batalkan reservasi'],
            ['name' => 'reservation.create.own_reservations', 'display_name' => 'Buat Reservasi Sendiri', 'group' => 'reservation', 'description' => 'Buat reservasi sendiri'],
            ['name' => 'reservation.read.own_reservations', 'display_name' => 'Lihat Reservasi Sendiri', 'group' => 'reservation', 'description' => 'Lihat reservasi sendiri'],
            ['name' => 'reservation.cancel.own_reservations', 'display_name' => 'Batalkan Reservasi Sendiri', 'group' => 'reservation', 'description' => 'Batalkan reservasi sendiri'],

            // --- 5. Fine Management Permission ---
            ['name' => 'fine.create.fines', 'display_name' => 'Charge Denda', 'group' => 'fine', 'description' => 'Charge denda'],
            ['name' => 'fine.read.fines', 'display_name' => 'Lihat Data Denda', 'group' => 'fine', 'description' => 'Lihat data denda'],
            ['name' => 'fine.process.payemnts', 'display_name' => 'Proses Pembayaran Denda', 'group' => 'fine', 'description' => 'Proses pembayaran'],
            ['name' => 'fine.waive.fines', 'display_name' => 'Waive/Hapus Denda', 'group' => 'fine', 'description' => 'Waive/hapus denda'],
            ['name' => 'fine.read.own_fines', 'display_name' => 'Lihat Denda Sendiri', 'group' => 'fine', 'description' => 'Lihat denda sendiri'],
            ['name' => 'fine.pay.own_fines', 'display_name' => 'Bayar Denda Sendiri', 'group' => 'fine', 'description' => 'Bayar denda sendiri'],

            // --- 6. Report & Analytics Permission ---
            ['name' => 'report.read.circulation_reports', 'display_name' => 'Laporan Sirkulasi (Read)', 'group' => 'report', 'description' => 'Laporan sirkulasi'],
            ['name' => 'report.read.member_reports', 'display_name' => 'Laporan Keanggotaan (Read)', 'group' => 'report', 'description' => 'Laporan keanggotaan'],
            ['name' => 'report.read.collection_reports', 'display_name' => 'Laporan Koleksi (Read)', 'group' => 'report', 'description' => 'Laporan koleksi'],
            ['name' => 'report.read.financial_reports', 'display_name' => 'Laporan Keuangan (Read)', 'group' => 'report', 'description' => 'Laporan keuangan'],
            ['name' => 'report.export.reports', 'display_name' => 'Export Laporan Umum', 'group' => 'report', 'description' => 'Export laporan'],
            ['name' => 'report.export.financial_reports', 'display_name' => 'Export Laporan Keuangan', 'group' => 'report', 'description' => 'Export laporan keuangan'],

            // --- 7. System Permission ---
            ['name' => 'system.manage.users', 'display_name' => 'Kelola User Accounts', 'group' => 'system', 'description' => 'Kelola user accounts'],
            ['name' => 'system.manage.roles', 'display_name' => 'Kelola Roles', 'group' => 'system', 'description' => 'Kelola roles'],
            ['name' => 'system.manage.permissions', 'display_name' => 'Kelola Permissions', 'group' => 'system', 'description' => 'Kelola permissions'],
            ['name' => 'system.manage.settings', 'display_name' => 'System Configuration', 'group' => 'system', 'description' => 'System configuration'],
            ['name' => 'system.view.audit_logs', 'display_name' => 'Lihat Audit Trail', 'group' => 'system', 'description' => 'Lihat audit trail'],
            ['name' => 'system.manage.location', 'display_name' => 'Kelola Lokasi/Cabang', 'group' => 'system', 'description' => 'Kelola lokasi/cabang'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}