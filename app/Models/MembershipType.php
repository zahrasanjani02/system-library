<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'borrow_limit',
        'borrow_duration',
        'price',
    ];

    public function members()
    {
        return $this->hasMany(Member::class, 'membership_type_id');
    }
}
