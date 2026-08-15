<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Register;

use App\Exceptions\Domain\Roles\RoleNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\AuthUserResource;
use App\Services\Auth\AuthService;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * @throws RoleNotFoundException
     * @throws ValidationException
     */
    public function __invoke(RegisterRequest $request): AuthUserResource
    {
        return new AuthUserResource($this->authService->register($request->getRegisterDTO()));
    }
}
