<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth\Logout;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class LogoutController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function __invoke(): JsonResponse
    {
        $this->authService->logout();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
