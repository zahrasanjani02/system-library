<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookLoan extends Model
{
    protected $table = 'book_loans';

    protected $fillable = [
        'member_id',
        'book_item_id',
        'loan_date',
        'due_date',
        'return_date',
        'membership_type_id',
        'loan_duration_days',
        'fine_amount',
        'fine_paid',
        'fine_paid_date',
        'notes',
        'status'
    ];

    protected $casts = [
        'loan_date' => 'datetime',
        'due_date' => 'datetime',
        'return_date' => 'datetime',
        'fine_paid_date' => 'datetime',
        'fine_amount' => 'decimal:2'
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function bookItem()
    {
        return $this->belongsTo(BookItem::class, 'book_item_id');
    }

    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class, 'membership_type_id');
    }

    public function finePayments()
    {
        return $this->hasMany(FinePayment::class, 'book_loan_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVE');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'RETURNED');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNull('return_date')
            ->where('due_date', '<', now());
    }

    // Accessors
    public function getIsOverdueAttribute()
    {
        return $this->return_date === null && $this->due_date < now();
    }

    public function getOverdueDaysAttribute()
    {
        if ($this->return_date) {
            return 0;
        }

        if ($this->due_date < now()) {
            return now()->diffInDays($this->due_date);
        }

        return 0;
    }
}