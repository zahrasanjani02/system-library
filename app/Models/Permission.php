<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi: Permission dimiliki oleh banyak Role (N:M)
     */
    public function roles(): BelongsToMany
    {
        // Menghubungkan Permission ke Role melalui tabel pivot 'role_permission'
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}