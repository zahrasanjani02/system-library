<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class Payment extends Model
{

    protected $fillable = [
        'member_id',
        'membership_type_id',
        'external_id',
        'va_number',
        'amount',
        'status',
        'payment_url',
        'expired_at',
        'paid_at',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }
}

