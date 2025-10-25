<?php
// database/migrations/2025_10_06_161305_create_roles_table.php (nama file bisa berbeda)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            
            // Kolom yang Anda minta:
            $table->string('name')->unique();           // Nama role (e.g., 'super_admin')
            $table->string('display_name');             // Nama role yang ditampilkan (e.g., 'System Administrator')
            $table->text('description')->nullable();    // Deskripsi role
            $table->boolean('is_active')->default(true); // Status aktif/tidak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};