<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Seller\ListSellerAssetsRequest;
use App\Http\Resources\Api\V1\Seller\SellerAssetListResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;

class ListSellerAssetsController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly AssetEloquent $assetEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws ValidationException
     */
    public function __invoke(ListSellerAssetsRequest $request): SellerAssetListResource
    {
        return new SellerAssetListResource(
            resource: $this->assetEloquent->paginateForSeller(
                seller: $this->authService->currentUser(),
                page: $request->getPage(),
                perPage: $request->getPerPage(),
            ),
            formOptions: $this->assetEloquent->formOptions(),
        );
    }
}
