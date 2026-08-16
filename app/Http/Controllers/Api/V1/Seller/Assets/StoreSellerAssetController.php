<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Seller\StoreAssetRequest;
use App\Http\Resources\Api\V1\Seller\SellerAssetResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class StoreSellerAssetController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly AssetEloquent $assetEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws ValidationException
     */
    public function __invoke(StoreAssetRequest $request): JsonResponse
    {
        $asset = $this->assetEloquent->createForSeller(
            seller: $this->authService->currentUser(),
            data: $request->getStoreAssetDTO(),
        );

        return (new SellerAssetResource($asset))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
