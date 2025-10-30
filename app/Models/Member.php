<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'membership_type_id',
        'membership_start',
        'membership_end',
        'status',
        'borrow_limit',
        'notes'
    ];

    // Relasi ke MembershipType
    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }

    public function loans()
    {
        return $this->hasMany(\App\Models\Loan::class, 'member_id');
    }


    // Relasi ke Reservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }


}
