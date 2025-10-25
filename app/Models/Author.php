<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini.
     * @var string
     */
    protected $table = 'authors';

    /**
     * Kolom-kolom yang diizinkan untuk diisi secara massal (mass assignment).
     * Kolom 'bio' diaktifkan.
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'bio', // Mengaktifkan kolom bio
    ];

    // ----------------------------------------------------------------------
    // RELASI ELOQUENT
    // ----------------------------------------------------------------------

    /**
     * Dapatkan semua buku yang ditulis oleh Penulis ini.
     * Relasi Many-to-Many menggunakan tabel pivot 'book_authors'.
     *
     * @return BelongsToMany
     */
    public function books(): BelongsToMany
    {
        // Menggunakan tabel pivot yang kita buat di migrasi
        return $this->belongsToMany(Book::class, 'author_book');
    }
}
