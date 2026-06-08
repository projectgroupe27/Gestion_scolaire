<?php
error_reporting(E_ALL & ~E_WARNING);

use Illuminate\Foundation\Application;
use App\Http\Middleware\LogActivite;
use App\Http\Middleware\RedirectBasedOnRole;
use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias utilisables dans les routes
        $middleware->alias([
            // Usage : ->middleware('role:admin,personnel')
            'role' => CheckRole::class,

            // Usage : ->middleware('guest.redirect')
            // Remplace le 'guest' par défaut de Breeze
            'guest.redirect' => RedirectBasedOnRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(fn() => false);
})->create();

