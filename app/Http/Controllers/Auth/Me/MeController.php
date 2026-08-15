<?php
declare(strict_types=1);

namespace App\Http\Controllers\Auth\Me;

use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\AuthUserResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class MeController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    /**
     * @throws AuthenticationException
     */
    public function __invoke(): AuthUserResource
    {
        return new AuthUserResource($this->authService->currentUser());
    }
}
