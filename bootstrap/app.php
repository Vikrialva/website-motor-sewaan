<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        //untuk mendefinisikan path routing
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
            'owner.auth' => \App\Http\Middleware\OwnerAuth::class,
            'renter.auth' => \App\Http\Middleware\RenterAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //untuk menampilkan halaman error custom
    })->create();
