<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Buyer\ListBuyerAssetsRequest;
use App\Http\Resources\Api\V1\Buyer\BuyerAssetListResource;
use Illuminate\Validation\ValidationException;

class ListBuyerAssetsController extends Controller
{
    public function __construct(
        private readonly AssetEloquent $assetEloquent,
    ) {}

    /**
     * @throws ValidationException
     */
    public function __invoke(ListBuyerAssetsRequest $request): BuyerAssetListResource
    {
        return new BuyerAssetListResource(
            resource: $this->assetEloquent->paginateForBuyer($request->getListBuyerAssetsDTO()),
            filterOptions: $this->assetEloquent->filterOptions(),
        );
    }
}
