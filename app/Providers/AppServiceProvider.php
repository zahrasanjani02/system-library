<?php

namespace App\Providers;

use App\Models\Loan; // Pastikan Model Loan di-import
use App\Policies\LoanPolicy; // Pastikan Policy di-import
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Daftarkan Policy di sini
        Loan::class => LoanPolicy::class, 
        // Tambahkan Policy lain jika ada
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // ...
    }
}