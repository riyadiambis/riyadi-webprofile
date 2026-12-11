<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /*
         | Di server, permintaan pengunjung datang lewat cloudflared lalu
         | Caddy, keduanya di container yang sama. Tanpa ini Laravel mengira
         | permintaannya HTTP biasa dan membuat tautan http:// di halaman
         | HTTPS. Hanya 127.0.0.1 yang dipercaya. Lihat docs/keputusan.md.
         */
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        $middleware->web(append: [
            SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
