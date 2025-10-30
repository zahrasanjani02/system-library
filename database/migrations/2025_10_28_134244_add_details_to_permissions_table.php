<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modifikasi tabel 'permissions' milik Spatie
        Schema::table('permissions', function (Blueprint $table) {
            // Kolom display_name (nama yang lebih mudah dibaca)
            // nullable() diizinkan untuk data yang sudah ada
            $table->string('display_name')->nullable()->after('name');

            // Kolom description (penjelasan detail permission)
            $table->text('description')->nullable()->after('display_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus kembali kolom jika terjadi rollback
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn(['display_name', 'description']);
        });
    }
};