<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan HasMany untuk Loans

class BookItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'code',
        'status', // Asumsi: 'available', 'loaned', 'lost', etc.
    ];

    /**
     * Relasi: Item ini milik sebuah Buku (N:1)
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Relasi: Item ini mungkin memiliki banyak riwayat peminjaman (1:N)
     * Note: Jika Loan hanya mencatat peminjaman saat ini, ini mungkin HasOne/MorphOne
     * Untuk riwayat, kita asumsikan HasMany.
     */
    public function loans(): HasMany
    {
        // Asumsi Model Loan ada
        return $this->hasMany(Loan::class);
    }
}
