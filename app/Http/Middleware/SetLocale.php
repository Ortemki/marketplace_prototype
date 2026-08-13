<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public static function apply(Request $request): void
    {
        $availableLocales = config('app.available_locales', ['en']);
        $locale = $request->getPreferredLanguage($availableLocales);

        App::setLocale($locale ?? config('app.fallback_locale', 'en'));
    }

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        self::apply($request);

        return $next($request);
    }
}
