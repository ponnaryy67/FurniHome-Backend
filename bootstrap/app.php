<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Trust Render proxy (HTTPS)
        $middleware->trustProxies(at: '*');

        // Register Role Middleware
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Redirect authenticated users based on their role
        $middleware->redirectUsersTo(function ($request) {
            $role = $request->user()?->role;
            return $role ? route($role . '.dashboard') : route('login');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


    