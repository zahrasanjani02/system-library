<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    // Hapus HasApiTokens dari daftar use traits
    use HasFactory, Notifiable; // <-- DIBUAT SEDERHANA HANYA HASFACTORY & NOTIFIABLE

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi: User dimiliki oleh satu Role (M:1)
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
    
    /**
     * Relasi: User memiliki banyak Loan (Peminjaman) (1:M)
     */
    public function loans(): HasMany
    {
        // Asumsi Loan Model ada
        return $this->hasMany(Loan::class); 
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE & PERMISSION HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Memeriksa apakah user memiliki Role SUPER_ADMIN.
     */
    public function isSuperAdmin(): bool
    {
        // Asumsi role 'SUPER_ADMIN' adalah role inti
        return $this->role?->name === 'SUPER_ADMIN';
    }
    
    /**
     * ALIAS: Memeriksa apakah user adalah Admin.
     * Metode ini ditambahkan untuk kompatibilitas dengan middleware CheckPermission.php
     * yang mungkin memanggil isAdmin().
     */
    public function isAdmin(): bool
    {
        return $this->isSuperAdmin();
    }


    /**
     * Memeriksa apakah user memiliki izin/permission tertentu.
     *
     * @param string $permission Nama permission (e.g., 'book.create.books')
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        // 1. Jika user adalah SUPER_ADMIN, kembalikan TRUE (akses penuh)
        if ($this->isSuperAdmin()) {
            return true;
        }

        // 2. Jika tidak punya role, kembalikan FALSE
        if (!$this->role) {
            return false;
        }

        // 3. Delegasikan pemeriksaan permission ke Model Role
        return $this->role->hasPermission($permission);
    }
}
