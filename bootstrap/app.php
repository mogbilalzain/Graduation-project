<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'student' => \App\Http\Middleware\EnsureStudentRole::class,
            'password.changed' => \App\Http\Middleware\EnsurePasswordChanged::class,
        ]);

        // Apply EnsurePasswordChanged to web routes globally
        $middleware->web(append: [
            \App\Http\Middleware\EnsurePasswordChanged::class,
        ]);

        // Redirect unauthenticated users based on route context
        $middleware->redirectGuestsTo(function ($request) {
            // Check if request is for staff/admin/registrar routes
            if ($request->is('admin/*') || $request->is('registrar/*') || $request->is('staff/*')) {
                return route('staff.login');
            }
            // Default to student login
            return route('student.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
