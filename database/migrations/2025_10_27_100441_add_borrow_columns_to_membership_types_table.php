<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk menambah kolom baru.
     */
    public function up(): void
{
    Schema::table('membership_types', function (Blueprint $table) {
        if (!Schema::hasColumn('membership_types', 'borrow_duration')) {
            $table->integer('borrow_duration')->default(0);
        }
    });
}


    /**
     * Balikkan perubahan (rollback).
     */
    public function down(): void
    {
        Schema::table('membership_types', function (Blueprint $table) {
            $table->dropColumn(['borrow_limit', 'borrow_duration']);
        });
    }
};
