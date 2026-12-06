<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\ActivityLogContextMiddleware::class,
        ]);

        $middleware->alias([
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'division.scope'     => \App\Http\Middleware\EnsureDivisionScope::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                \App\Services\ActivityLogger::logAuth(
                    'UNAUTHENTICATED_ACCESS',
                    'Percobaan akses ke halaman admin tanpa autentikasi: ' . $request->path(),
                    null,
                    'Failed'
                );
            }

            return null; // Let Laravel perform default redirect/JSON response
        });

        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, Request $request) {
            \App\Services\ActivityLogger::logAccessDenied(
                (auth()->user()?->name ?? 'Pengguna') . ' ditolak aksesnya (403) pada: ' . $request->path(),
                'Keamanan'
            );

            return null;
        });

        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $maxPost = ini_get('post_max_size') ?: '8M';
            $message = "Ukuran total data atau file yang dikirim melebihi batas maksimal server ({$maxPost}). Silakan kurangi ukuran/jumlah file atau naikkan post_max_size pada konfigurasi PHP.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 413);
            }

            return redirect()->back()->with('error', $message);
        });
    })->create();
