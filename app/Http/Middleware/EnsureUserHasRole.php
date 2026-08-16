<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Exceptions\Domain\Permissions\PermissionDeniedException;
use App\Models\Users\User;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * @param Closure(Request): Response $next
     * @param string ...$roles
     *
     * @throws AuthenticationException
     * @throws PermissionDeniedException
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles,
    ): Response {
        $user = $request->user();

        if (! $user instanceof User) {
            throw new AuthenticationException();
        }

        $user->loadMissing('role');

        if (! in_array($user->role->slug->value, $roles, true)) {
            throw new PermissionDeniedException();
        }

        return $next($request);
    }
}
