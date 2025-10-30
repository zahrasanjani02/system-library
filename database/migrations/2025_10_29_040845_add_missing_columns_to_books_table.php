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
        Schema::table('books', function (Blueprint $table) {
            // Tambahkan kolom yang hilang
            if (!Schema::hasColumn('books', 'author')) {
                $table->string('author', 255)->nullable();
            }
            if (!Schema::hasColumn('books', 'language')) {
                $table->string('language', 50)->default('Indonesia')->nullable();
            }
            if (!Schema::hasColumn('books', 'pages')) {
                $table->integer('pages')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumnIfExists('author');
            $table->dropColumnIfExists('language');
            $table->dropColumnIfExists('pages');
        });
    }
};