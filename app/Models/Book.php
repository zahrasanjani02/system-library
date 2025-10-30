<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute; // <-- Tambahkan ini

class Book extends Model
{
    use HasFactory;

    /**
     * Field yang diizinkan untuk mass assignment.
     * Termasuk ID untuk relasi foreign key.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'category_id',
        'description',
        'total_copies',
        'available_copies',
        'cover_image',
        'language',
        'pages',
        'edition',
        'price',
        'status'
    ];

    protected $casts = [
        'publication_year' => 'integer', // YEAR ke int
        'price' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi: Satu Buku dimiliki oleh satu Publisher (N:1).
     *
     * @return BelongsTo
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    /**
     * Relasi: Satu Buku dimiliki oleh satu Category (N:1).
     *
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Buku memiliki banyak Authors (N:M).
     * Menggunakan tabel pivot default 'author_book' (berdasarkan konvensi).
     *
     * @return BelongsToMany
     */
    public function authors(): BelongsToMany
    {
        // Koreksi relasi Many-to-Many: hapus argumen kedua
        return $this->belongsToMany(Author::class);
    }

    /**
     * Relasi: Satu Buku memiliki banyak Item Fisik (BookItem) (1:N).
     * Item Fisik adalah salinan buku yang sebenarnya (dengan kode barang/barcode).
     *
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(BookItem::class);
    }

    // Relasi ke Reservation
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function bookItems()
    {
        return $this->hasMany(BookItem::class);
    }
    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    /**
     * Accessor untuk menghitung jumlah stok yang tersedia (Item yang TIDAK sedang dipinjam).
     */
    protected function availableStock(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Total item yang tersedia adalah jumlah BookItem dikurangi yang sedang dipinjam.
                // Asumsi: Relasi 'loan' ada di BookItem dan return_date null = sedang dipinjam.
    
                // Jika Model Loan belum dibuat/tidak memiliki kolom return_date, 
                // Anda mungkin perlu menyesuaikan logika di BookItem.php atau menggunakan status.
    
                // Berdasarkan Model BookItem yang Anda berikan (hanya memiliki 'status'):
                // Kita akan berasumsi bahwa 'status' di BookItem dapat digunakan untuk menentukan ketersediaan.
    
                // JIKA BookItem memiliki kolom 'status' (e.g., 'available', 'loaned'):
                return $this->items()->where('status', 'available')->count();

                // CATATAN PENTING: Jika Anda menggunakan tabel Loan untuk mencatat peminjaman,
                // Anda HARUS mengubah logika di atas untuk menghitung item yang tidak terkait dengan Loan aktif.
                // Contoh: return $this->items()->whereDoesntHave('loans', fn($q) => $q->whereNull('return_date'))->count();
                //     return $this->items()->whereDoesntHave('loans', fn($q) => $q->whereNull('return_date'))->count();
            }
        );
    }
}
