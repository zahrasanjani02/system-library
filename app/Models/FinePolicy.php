<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinePolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'fine_per_day',
        'max_fine',
        'grace_period_days',
        'description',
        'status',
    ];
}
