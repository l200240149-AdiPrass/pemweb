<?php

/**
 * Konfigurasi bootstrap Laravel: memuat routing, middleware khusus, dan penanganan exception.
 */


use App\Http\Middleware\AdminOnly;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->alias(['admin' => AdminOnly::class]);
        $middleware->trustProxies(at: '*');
    })->withExceptions()->create();
