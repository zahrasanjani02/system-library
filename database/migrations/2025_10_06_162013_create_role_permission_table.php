<?php
// database/migrations/2025_10_06_162013_create_role_permission_table.php (nama file bisa berbeda)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permission', function (Blueprint $table) {
            $table->id();

            // Foreign Key ke tabel roles
            $table->foreignId('role_id')
                  ->constrained('roles') 
                  ->onDelete('cascade'); 

            // Foreign Key ke tabel permissions
            $table->foreignId('permission_id')
                  ->constrained('permissions') 
                  ->onDelete('cascade'); 
            
            // Constraint unik: Mencegah satu role memiliki permission yang sama dua kali
            $table->unique(['role_id', 'permission_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permission');
    }
};