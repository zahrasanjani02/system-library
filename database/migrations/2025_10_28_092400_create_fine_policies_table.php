<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fine_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // misal: "Denda Reguler"
            $table->decimal('fine_per_day', 10, 2)->default(0); // denda per hari
            $table->decimal('max_fine', 10, 2)->nullable(); // denda maksimum per pinjaman
            $table->integer('grace_period_days')->default(0); // hari tenggang
            $table->text('description')->nullable(); // opsional
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fine_policies');
    }
};
