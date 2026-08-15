<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Logout;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;

class LogoutController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function __invoke(): JsonResponse
    {
        $this->authService->logout();

        return new JsonResponse(null, 204);
    }
}
