<?php
// database/migrations/2025_10_06_161724_create_permissions_table.php (nama file bisa berbeda)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            
            // Kolom yang Anda minta:
            $table->string('name')->unique();           // Nama permission unik (e.g., 'book.create.books')
            $table->string('display_name');             // Nama permission yang ditampilkan (e.g., 'Tambah data buku baru')
            $table->string('group')->nullable();         // Group (e.g., 'book', 'member', 'fine')
            $table->text('description')->nullable();    // Deskripsi permission
            $table->boolean('is_active')->default(true); // Status aktif/tidak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};