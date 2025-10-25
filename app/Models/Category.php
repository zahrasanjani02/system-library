<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * Kolom-kolom yang boleh diisi melalui mass assignment (misalnya, Category::create()).
     * Karena Anda menggunakan Category::updateOrCreate(['name' => $name]) di seeder, 
     * 'name' harus ada di sini.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug', // Tambahan: kolom slug untuk URL yang bagus (opsional)
    ];

    // --- Relasi Model (Jika ada buku yang memiliki kategori ini) ---

    /**
     * Dapatkan semua buku yang termasuk dalam kategori ini.
     */
    public function books()
    {
        // Asumsi relasi One-to-Many: Satu Kategori punya banyak Buku
        return $this->hasMany(Book::class);
    }
}