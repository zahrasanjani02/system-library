<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('book_item_id')->constrained('book_items')->cascadeOnDelete();
            $table->enum('status', ['PENDING', 'CONFIRMED', 'CANCELLED', 'EXPIRED', 'FULFILLED'])->default('PENDING');
            $table->timestamp('reserved_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable(); // ketika jadi pinjaman
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['member_id', 'book_item_id']);
        });

        // Optional: cegah >1 reservation aktif untuk item yang sama
        // Buat partial unique index via raw statement (MySQL 8/PG recommended)
        DB::statement("
            CREATE UNIQUE INDEX uniq_active_reservation_per_item
            ON reservations (book_item_id)
            WHERE status IN ('PENDING','CONFIRMED')
        ");
    }

    public function down(): void
    {
        DB::statement("DROP INDEX IF EXISTS uniq_active_reservation_per_item");
        Schema::dropIfExists('reservations');
    }
};
