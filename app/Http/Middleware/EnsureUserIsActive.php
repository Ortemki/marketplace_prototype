<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Users\UserStatus;
use App\Exceptions\Domain\Users\AccountSuspendedException;
use App\Models\Users\User;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * @param Closure(Request): Response $next
     *
     * @throws AccountSuspendedException
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            throw new AuthenticationException();
        }

        if ($user->status !== UserStatus::Active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->is('api/*') || $request->expectsJson()) {
                throw new AccountSuspendedException();
            }

            return redirect()->route('account.suspended');
        }

        return $next($request);
    }
}
