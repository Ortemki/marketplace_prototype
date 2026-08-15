<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Eloquent\Assets\AssetPurchaseEloquent;
use App\Exceptions\Domain\Assets\AssetAlreadyPurchasedException;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Exceptions\Domain\Assets\InsufficientBalanceException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Buyer\PurchasedAssetResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class PurchaseAssetController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly AssetEloquent $assetEloquent,
        private readonly AssetPurchaseEloquent $assetPurchaseEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws AssetNotFoundException
     * @throws InsufficientBalanceException
     * @throws AssetAlreadyPurchasedException
     */
    public function __invoke(string $asset): PurchasedAssetResource
    {
        $user = $this->authService->currentUser();
        $assetModel = $this->assetEloquent->findVisibleForBuyerBySlugOrFail($asset, trackView: false);

        return new PurchasedAssetResource(
            $this->assetPurchaseEloquent->purchase($user, $assetModel),
        );
    }
}
