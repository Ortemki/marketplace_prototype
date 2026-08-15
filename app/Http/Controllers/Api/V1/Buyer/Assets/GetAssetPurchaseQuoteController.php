<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Eloquent\Assets\AssetPurchaseEloquent;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Buyer\AssetPurchaseQuoteResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class GetAssetPurchaseQuoteController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly AssetEloquent $assetEloquent,
        private readonly AssetPurchaseEloquent $assetPurchaseEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws AssetNotFoundException
     */
    public function __invoke(string $asset): AssetPurchaseQuoteResource
    {
        $user = $this->authService->currentUser();
        $assetModel = $this->assetEloquent->findVisibleForBuyerBySlugOrFail($asset, trackView: false);

        return new AssetPurchaseQuoteResource(
            $this->assetPurchaseEloquent->quoteFor($user, $assetModel),
        );
    }
}
