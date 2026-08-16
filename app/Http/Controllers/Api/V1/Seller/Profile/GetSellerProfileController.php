<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Profile;

use App\Eloquent\Users\SellerProfileEloquent;
use App\Exceptions\Domain\Users\SellerProfileNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Seller\SellerProfileResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class GetSellerProfileController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly SellerProfileEloquent $sellerProfileEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws SellerProfileNotFoundException
     */
    public function __invoke(): SellerProfileResource
    {
        return new SellerProfileResource(
            $this->sellerProfileEloquent->findForUserOrFail($this->authService->currentUser()),
        );
    }
}
