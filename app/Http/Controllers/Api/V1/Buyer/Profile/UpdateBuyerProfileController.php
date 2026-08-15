<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Profile;

use App\Eloquent\Assets\AssetPurchaseEloquent;
use App\Eloquent\Users\BuyerProfileEloquent;
use App\Exceptions\Domain\Users\BuyerProfileNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Buyer\UpdateBuyerProfileRequest;
use App\Http\Resources\Api\V1\Buyer\BuyerProfileResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

class UpdateBuyerProfileController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly BuyerProfileEloquent $buyerProfileEloquent,
        private readonly AssetPurchaseEloquent $assetPurchaseEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws BuyerProfileNotFoundException
     * @throws ValidationException
     */
    public function __invoke(UpdateBuyerProfileRequest $request): BuyerProfileResource
    {
        $user = $this->authService->currentUser();

        $profile = $this->buyerProfileEloquent->updateFromDto(
            user: $user,
            data: $request->getUpdateBuyerProfileDTO(),
        );

        return new BuyerProfileResource(
            resource: $profile,
            availableCategories: $this->buyerProfileEloquent->allCategories(),
            availableCurrencies: $this->buyerProfileEloquent->allCurrencies(),
            purchasedAssets: $this->assetPurchaseEloquent->forBuyer($user),
        );
    }
}
