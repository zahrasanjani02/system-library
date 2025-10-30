<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE & PERMISSION HELPERS
    |--------------------------------------------------------------------------
    */

    public function isSuperAdmin(): bool
    {
        // Spatie: langsung cek berdasarkan nama role
        return $this->hasRole('SUPER_ADMIN');
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin();
    }

    public function hasPermission(string $permission): bool
    {
        // Spatie otomatis handle permission lewat trait
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->hasPermissionTo($permission);
    }
}
