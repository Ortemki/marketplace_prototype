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
        /** @var list<string> $availableLocales */
        $availableLocales = config('app.available_locales', ['en']);
        $fallback = (string) config('app.fallback_locale', 'en');

        $candidate = $request->hasSession()
            ? $request->session()->get('locale')
            : null;

        $candidate ??= $request->cookie('locale');

        $locale = is_string($candidate) && in_array($candidate, $availableLocales, true)
            ? $candidate
            : $fallback;

        App::setLocale($locale);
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
