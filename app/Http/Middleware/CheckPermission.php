<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Exceptions\Domain\Permissions\PermissionDeniedException;
use App\Models\Users\User;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * @param Closure(Request): Response $next
     *
     * @throws AuthenticationException
     * @throws PermissionDeniedException
     */
    public function handle(
        Request $request,
        Closure $next,
        string $permission,
    ): Response {
        $user = $request->user();

        if (! $user instanceof User) {
            throw new AuthenticationException();
        }

        $user->loadMissing('role.permissions');

        if (! $user->role->permissions->contains('slug', $permission)) {
            throw new PermissionDeniedException();
        }

        return $next($request);
    }
}
