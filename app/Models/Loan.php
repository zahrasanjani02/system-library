<?php

namespace App\Models;
use HasFactory;


use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'member_id',
        'book_item_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function bookItem()
    {
        return $this->belongsTo(BookItem::class);
    }
}

