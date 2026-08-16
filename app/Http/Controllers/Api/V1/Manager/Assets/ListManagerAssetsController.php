<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manager\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Manager\ListManagerAssetsRequest;
use App\Http\Resources\Api\V1\Manager\ManagerAssetListResource;

class ListManagerAssetsController extends Controller
{
    public function __construct(
        private readonly AssetEloquent $assetEloquent,
    ) {}

    public function __invoke(ListManagerAssetsRequest $request): ManagerAssetListResource
    {
        return new ManagerAssetListResource(
            resource: $this->assetEloquent->paginateForManager($request->getListManagerAssetsDTO()),
            filterOptions: $this->assetEloquent->filterOptionsForManager(),
        );
    }
}
