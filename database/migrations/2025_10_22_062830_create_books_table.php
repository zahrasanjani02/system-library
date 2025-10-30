<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            // 1. id
            $table->id();

            // 2. isbn
            $table->string('isbn', 20)->nullable()->unique();

            // 3. title
            $table->string('title', 255);

            // 4. author
            $table->string('author', 255);

            // 5. publisher (FK)
            $table->string('publisher', 255)->nullable();

            // 6. publication_year
            $table->year('publication_year')->nullable();

            // 7. category_id (FK)
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // 8. description
            $table->text('description')->nullable();

            // 9. total_copies
            $table->unsignedInteger('total_copies')->default(1);

            // 10. available_copies
            $table->unsignedInteger('available_copies')->default(1);

            // 11. cover_image
            $table->string('cover_image', 255)->nullable();

            // 12. language
            $table->string('language', 50)->default('Indonesia');

            // 13. pages
            $table->unsignedInteger('pages')->nullable();

            // 14. edition
            $table->string('edition', 100)->nullable();

            // 15. price
            $table->decimal('price', 10, 2)->nullable();

            // 16. status
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'REMOVED'])->default('ACTIVE');

            // 17-18. timestamps
            $table->timestamps();

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('set null');

            $table->index('status');
            $table->index('available');

            // (Opsional) CHECK constraint MySQL 8+ untuk available <= total
            // Abaikan jika DB kamu belum dukung CHECK atau gunakan logic di layer aplikasi.
        });

        // CHECK constraints (opsional, MySQL 8.0.16+)
        // DB::statement("ALTER TABLE books ADD CONSTRAINT chk_copies CHECK (available_copies <= total_copies)");
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
