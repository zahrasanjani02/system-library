<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->string('code', 50)->unique();
            $table->enum('status', ['available', 'borrowed', 'damaged'])->default('available');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('book_items');
    }
};
