<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'amount',
        'description',
        'paid',
        'payment_reference'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

}
