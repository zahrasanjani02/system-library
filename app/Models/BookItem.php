<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // Tambahkan HasMany untuk Loans

class BookItem extends Model
{
    use HasFactory;
    protected $table = 'book_items';

    protected $fillable = [
        'book_id',
        'barcode',
        'call_number',
        'acquisition_date',
        'condition',
        'status',
        'last_maintenance',
        'maintenance_cost'
    ];

    protected $casts = [
        'acquisition_date' => 'date',
        'last_maintenance' => 'date',
        'maintenance_cost' => 'decimal:2'
    ];

    /**
     * Relasi: Item ini milik sebuah Buku (N:1)
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    /**
     * Relasi: Item ini mungkin memiliki banyak riwayat peminjaman (1:N)
     * Note: Jika Loan hanya mencatat peminjaman saat ini, ini mungkin HasOne/MorphOne
     * Untuk riwayat, kita asumsikan HasMany.
     */
    public function loans()
    {
        return $this->hasMany(BookLoan::class, 'book_item_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'book_item_id');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'AVAILABLE');
    }

    public function scopeBorrowed($query)
    {
        return $query->where('status', 'BORROWED');
    }

    public function scopeDamaged($query)
    {
        return $query->where('status', 'DAMAGED');
    }
}
