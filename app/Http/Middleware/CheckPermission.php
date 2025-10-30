<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string $permission The permission required to access the route.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Cek apakah user adalah Super Admin (Super Admin bypass semua permission check)
        // Metode ini harus ditambahkan di Model User (sudah kita lakukan)
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }        

        // 3. Cek Permission: panggil method hasPermission() dari Model User
        if (!$user->hasPermission($permission)) {
            // Jika tidak punya izin, kembalikan 403 Forbidden
            abort(403, 'Akses Ditolak. Anda tidak memiliki izin (' . $permission . ') untuk mengakses sumber daya ini.');
        }
        
        // izinkan kalau punya salah satu permission dari daftar
    foreach ($permissions as $permission) {
        if ($user->hasPermission($permission)) {
            return $next($request);
        }
    }
    
    if (!$user->hasPermission($permission)) {
        dd('no permission:', $permission);
        abort(403, 'Akses Ditolak...');
    }    

    abort(403, 'Akses Ditolak. Anda tidak memiliki izin yang diperlukan.');

        return $next($request);
    }
}
