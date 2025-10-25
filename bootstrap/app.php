<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckPermission; // PENTING: Import Middleware Anda

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // --- Middleware Aliases (Menggantikan Kernel.php $middlewareAliases) ---
        $middleware->alias([
            'permission' => CheckPermission::class, // Alias untuk CheckPermission Middleware
        ]);
        // ---------------------------------------------------------------------
        
        // $middleware->web([ ... ]); // Jika ada middleware group web kustom
        // $middleware->api([ ... ]); // Jika ada middleware group api kustom
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
