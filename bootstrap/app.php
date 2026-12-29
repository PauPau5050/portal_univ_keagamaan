<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai reverse proxy Vercel agar deteksi HTTPS & IP klien akurat.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // SEMENTARA untuk diagnosa error 500 — hapus lagi setelah ketemu!
        $exceptions->render(function (\Throwable $e, Request $request) {
            $mask = fn (string $text): string => (string) preg_replace(
                ['/(password|pwd|secret|token|key)=[^\s;&"\']+/i', '/:\/\/([^:\s\/]+):([^@\s\/]+)@/'],
                ['$1=***', '://$1:***@'],
                $text,
            );

            $prev = $e->getPrevious();
            $info = implode("\n", [
                'CLASS: '.get_class($e),
                'FILE: '.str_replace(base_path(), '', $e->getFile()).':'.$e->getLine(),
                'MESSAGE: '.$mask($e->getMessage()),
                'PREVIOUS: '.($prev ? get_class($prev).' - '.$mask($prev->getMessage()) : 'none'),
                'APP_ENV: '.config('app.env'),
                'APP_DEBUG(config): '.(config('app.debug') ? 'true' : 'false'),
                'APP_DEBUG(raw): '.var_export([
                    'env' => env('APP_DEBUG'),
                    'getenv' => getenv('APP_DEBUG'),
                    '_ENV' => $_ENV['APP_DEBUG'] ?? null,
                    '_SERVER' => $_SERVER['APP_DEBUG'] ?? null,
                ], true),
                'APP_KEY_SET: '.(empty(config('app.key')) ? 'no' : 'yes'),
                'DB_CONNECTION: '.config('database.default'),
            ]);

            return new Response($info, 500, ['Content-Type' => 'text/plain; charset=utf-8']);
        });
    })->create();