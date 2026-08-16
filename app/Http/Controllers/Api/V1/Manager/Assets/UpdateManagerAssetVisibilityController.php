<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manager\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Manager\UpdateManagerAssetVisibilityRequest;
use App\Http\Resources\Api\V1\Manager\ManagerAssetResource;

class UpdateManagerAssetVisibilityController extends Controller
{
    public function __construct(
        private readonly AssetEloquent $assetEloquent,
    ) {}

    public function __invoke(UpdateManagerAssetVisibilityRequest $request, int $asset): ManagerAssetResource
    {
        return new ManagerAssetResource(
            $this->assetEloquent->updateVisibility(
                $request->getUpdateAssetVisibilityDTO($asset),
            ),
        );
    }
}
