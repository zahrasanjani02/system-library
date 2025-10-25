<?php
// database/migrations/2025_10_06_162529_add_role_id_to_users_table.php (nama file bisa berbeda)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan foreign key role_id
            $table->foreignId('role_id')
                  ->nullable()          // Role ID boleh kosong (penting untuk user yang sudah ada)
                  ->constrained('roles') // Relasi ke tabel 'roles'
                  ->onDelete('set null') // Jika role dihapus, role_id di user menjadi NULL
                  ->after('email');     
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Urutan penting: Hapus foreign key constraint dulu, baru hapus kolom
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};