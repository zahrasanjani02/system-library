<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (!$request->expectsJson()) {
            return route('login');
        }

        return null;
    }

    /**
     * Handle an incoming request.
     */
    public function handle($request, \Closure $next, ...$guards): mixed
    {
        $this->authenticate($request, $guards);

        // Redirect berdasarkan role setelah login
        $user = auth()->user();

        if ($user) {
            // Jika user adalah admin, redirect ke admin dashboard
            if ($user->hasRole('admin')) {
                if ($request->path() !== 'dashboard' && !str_starts_with($request->path(), 'admin')) {
                    return redirect()->route('dashboard');
                }
            }

            // Jika user adalah member, redirect ke member dashboard
            else if ($user->hasRole('member')) {
                if ($request->path() !== 'member/dashboard' && !str_starts_with($request->path(), 'member')) {
                    return redirect()->route('member.dashboard');
                }
            }
        }

        return $next($request);
    }
}