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
        Schema::create('book_loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('book_item_id');
            $table->unsignedBigInteger('membership_type_id')->nullable();
            $table->dateTime('loan_date');
            $table->dateTime('due_date');
            $table->dateTime('return_date')->nullable();
            $table->integer('loan_duration_days')->default(14);
            $table->decimal('fine_amount', 12, 2)->default(0);
            $table->boolean('fine_paid')->default(false);
            $table->dateTime('fine_paid_date')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['ACTIVE', 'RETURNED', 'LOST', 'DAMAGED'])->default('ACTIVE');
            $table->timestamps();

            // Foreign keys
            $table->foreign('member_id')
                ->references('id')
                ->on('members')
                ->onDelete('cascade');

            $table->foreign('book_item_id')
                ->references('id')
                ->on('book_items')
                ->onDelete('cascade');

            $table->foreign('membership_type_id')
                ->references('id')
                ->on('membership_types')
                ->onDelete('set null');

            // Indexes
            $table->index('member_id');
            $table->index('book_item_id');
            $table->index('status');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_loans');
    }
};