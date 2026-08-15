<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Buyer\AssetResource;

class GetBuyerAssetController extends Controller
{
    public function __construct(
        private readonly AssetEloquent $assetEloquent,
    ) {}

    /**
     * @throws AssetNotFoundException
     */
    public function __invoke(string $asset): AssetResource
    {
        return new AssetResource(
            $this->assetEloquent->findVisibleForBuyerBySlugOrFail($asset),
        );
    }
}
