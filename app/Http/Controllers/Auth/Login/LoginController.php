<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Login;

use App\Exceptions\Domain\Users\AccountSuspendedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\AuthUserResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * @throws AccountSuspendedException
     * @throws AuthenticationException
     * @throws ValidationException
     */
    public function __invoke(LoginRequest $request): AuthUserResource
    {
        return new AuthUserResource($this->authService->login($request->getLoginDTO()));
    }
}
