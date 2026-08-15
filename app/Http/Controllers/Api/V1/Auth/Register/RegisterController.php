<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth\Register;

use App\Exceptions\Domain\Roles\RoleNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Resources\Api\V1\Auth\AuthUserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class RegisterController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * @throws RoleNotFoundException
     * @throws ValidationException
     */
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        return (new AuthUserResource($this->authService->register($request->getRegisterDTO())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
