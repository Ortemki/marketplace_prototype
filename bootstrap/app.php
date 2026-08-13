<?php
declare(strict_types=1);

use App\Exceptions\ApiExceptionRenderer;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web/common.php',
            __DIR__.'/../routes/web/auth.php',
            __DIR__.'/../routes/web/roles/buyer.php',
            __DIR__.'/../routes/web/roles/seller.php',
            __DIR__.'/../routes/web/roles/manager.php',
        ],
        api: [
            __DIR__.'/../routes/api/common.php',
            __DIR__.'/../routes/api/auth.php',
            __DIR__.'/../routes/api/roles/buyer.php',
            __DIR__.'/../routes/api/roles/seller.php',
            __DIR__.'/../routes/api/roles/manager.php',
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->appendToGroup('api', SetLocale::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $e, Request $request) {
            return app(ApiExceptionRenderer::class)->render($e, $request);
        });
    })->create();
