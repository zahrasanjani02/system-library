<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publisher extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Kolom 'name' harus diizinkan untuk mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        // Tambahkan kolom lain di tabel publisher (misalnya 'address', 'phone') jika ada.
    ];

    // ----------------------------------------------------------------------
    // RELASI ELOQUENT
    // ----------------------------------------------------------------------

    /**
     * Dapatkan semua buku yang diterbitkan oleh Publisher ini.
     *
     * @return HasMany
     */
    public function books(): HasMany
    {
        // Asumsi relasi One-to-Many: Satu Penerbit (Publisher) punya banyak Buku.
        return $this->hasMany(Book::class);
    }
}