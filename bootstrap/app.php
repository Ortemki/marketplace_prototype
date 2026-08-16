<?php
declare(strict_types=1);

use App\Exceptions\ApiExceptionRenderer;
use App\Exceptions\Domain\Users\AccountSuspendedException;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetLocale;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;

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
            __DIR__.'/../routes/api/v1/common.php',
            __DIR__.'/../routes/api/v1/auth.php',
            __DIR__.'/../routes/api/v1/roles/buyer.php',
            __DIR__.'/../routes/api/v1/roles/seller.php',
            __DIR__.'/../routes/api/v1/roles/manager.php',
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api/v1',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('auth.login'));
        $middleware->redirectUsersTo('/');

        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->appendToGroup('api', SetLocale::class);

        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'permission' => CheckPermission::class,
            'role' => EnsureUserHasRole::class,
        ]);

        $middleware->api(prepend: [
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            ValidateCsrfToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($e instanceof AccountSuspendedException && ! $request->is('api/*') && ! $request->expectsJson()) {
                return redirect()->route('account.suspended');
            }

            return app(ApiExceptionRenderer::class)->render($e, $request);
        });
    })->create();
