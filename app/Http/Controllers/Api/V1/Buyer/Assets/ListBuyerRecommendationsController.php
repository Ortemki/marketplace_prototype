<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Assets;

use App\Eloquent\Assets\AssetEloquent;
use App\Eloquent\Users\BuyerProfileEloquent;
use App\Exceptions\Domain\Users\BuyerProfileNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Buyer\ListBuyerRecommendationsRequest;
use App\Http\Resources\Api\V1\Buyer\BuyerRecommendationsResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class ListBuyerRecommendationsController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly BuyerProfileEloquent $buyerProfileEloquent,
        private readonly AssetEloquent $assetEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws BuyerProfileNotFoundException
     */
    public function __invoke(ListBuyerRecommendationsRequest $request): BuyerRecommendationsResource
    {
        $user = $this->authService->currentUser();
        $profile = $this->buyerProfileEloquent->findForUserOrFail($user);
        $categories = $profile->categories;

        if ($categories->isEmpty()) {
            return new BuyerRecommendationsResource(
                configured: false,
                categories: $categories,
                assets: collect(),
            );
        }

        $categoryIds = $categories->pluck('id')->all();
        $previewLimit = $request->previewLimit();

        if ($previewLimit !== null) {
            $total = $this->assetEloquent->countForBuyerByCategoryIds($categoryIds);

            return new BuyerRecommendationsResource(
                configured: true,
                categories: $categories,
                assets: $this->assetEloquent->previewForBuyerByCategoryIds($categoryIds, $previewLimit),
                pagination: [
                    'total' => $total,
                ],
            );
        }

        $paginator = $this->assetEloquent->paginateForBuyerByCategoryIds(
            categoryIds: $categoryIds,
            page: $request->page(),
            perPage: $request->perPage(),
        );

        return new BuyerRecommendationsResource(
            configured: true,
            categories: $categories,
            assets: $paginator,
            pagination: [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        );
    }
}
