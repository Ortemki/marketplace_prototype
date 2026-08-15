<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Profile;

use App\Eloquent\Assets\AssetPurchaseEloquent;
use App\Eloquent\Users\BuyerProfileEloquent;
use App\Exceptions\Domain\Users\BuyerProfileNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Buyer\BuyerProfileResource;
use App\Models\Users\User;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class GetBuyerProfileController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly BuyerProfileEloquent $buyerProfileEloquent,
        private readonly AssetPurchaseEloquent $assetPurchaseEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws BuyerProfileNotFoundException
     */
    public function __invoke(): BuyerProfileResource
    {
        $user = $this->authService->currentUser();

        return new BuyerProfileResource(
            resource: $this->buyerProfileEloquent->findForUserOrFail($user),
            availableCategories: $this->buyerProfileEloquent->allCategories(),
            availableCurrencies: $this->buyerProfileEloquent->allCurrencies(),
            purchasedAssets: $this->assetPurchaseEloquent->forBuyer($user),
        );
    }
}
