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
            // Hanya tambahkan kolom jika belum ada
            if (!Schema::hasColumn('books', 'total_copies')) {
                $table->integer('total_copies')->default(1);
            }
            if (!Schema::hasColumn('books', 'available_copies')) {
                $table->integer('available_copies')->default(1);
            }
            if (!Schema::hasColumn('books', 'cover_image')) {
                $table->string('cover_image', 255)->nullable();
            }
            if (!Schema::hasColumn('books', 'language')) {
                $table->string('language', 50)->default('Indonesia')->nullable();
            }
            if (!Schema::hasColumn('books', 'pages')) {
                $table->integer('pages')->nullable();
            }
            if (!Schema::hasColumn('books', 'edition')) {
                $table->string('edition', 100)->nullable();
            }
            if (!Schema::hasColumn('books', 'price')) {
                $table->decimal('price', 12, 2)->nullable();
            }
            if (!Schema::hasColumn('books', 'status')) {
                $table->enum('status', ['ACTIVE', 'INACTIVE', 'REMOVED'])->default('ACTIVE');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumnIfExists('total_copies');
            $table->dropColumnIfExists('available_copies');
            $table->dropColumnIfExists('cover_image');
            $table->dropColumnIfExists('language');
            $table->dropColumnIfExists('pages');
            $table->dropColumnIfExists('edition');
            $table->dropColumnIfExists('price');
            $table->dropColumnIfExists('status');
        });
    }
};