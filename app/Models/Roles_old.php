<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

class Roles_old extends Model
{
    use HasRoles;
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'guard_name',
        'is_active',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi: Role memiliki banyak Permission (N:M)
     */
    public function permissions(): BelongsToMany
    {
        // Menghubungkan Role ke Permission melalui tabel pivot 'role_permission'
        return $this->belongsToMany(Permission::class, 'role_permission');
    }

    /**
     * Method helper untuk memeriksa apakah Role ini memiliki izin tertentu
     * * @param string $permission Nama permission (e.g., 'book.create.books')
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        // Cek apakah permission ada dalam koleksi permissions milik role ini
        return $this->permissions()->where('name', $permission)->exists();
    }
}