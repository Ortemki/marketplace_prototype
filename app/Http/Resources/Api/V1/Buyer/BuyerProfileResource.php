<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\Models\Assets\AssetPurchase;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Users\BuyerBudget;
use App\Models\Users\BuyerProfile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BuyerProfile
 */
class BuyerProfileResource extends JsonResource
{
    /**
     * @param Collection<int, Category> $availableCategories
     * @param Collection<int, Currency> $availableCurrencies
     * @param Collection<int, AssetPurchase> $purchasedAssets
     */
    public function __construct(
        BuyerProfile $resource,
        private readonly Collection $availableCategories,
        private readonly Collection $availableCurrencies,
        private readonly Collection $purchasedAssets,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'bio' => $this->bio,
            'categories' => $this->categories->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values()->all(),
            'budgets' => $this->budgets->map(fn (BuyerBudget $budget): array => [
                'currency_id' => $budget->currency_id,
                'code' => $budget->currency->code,
                'symbol' => $budget->currency->symbol,
                'min_budget_cents' => $budget->min_budget_cents,
                'max_budget_cents' => $budget->max_budget_cents,
                'balance_cents' => $budget->balance_cents,
            ])->values()->all(),
            'available_categories' => $this->availableCategories->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values()->all(),
            'available_currencies' => $this->availableCurrencies->map(fn (Currency $currency): array => [
                'id' => $currency->id,
                'code' => $currency->code,
                'symbol' => $currency->symbol,
            ])->values()->all(),
            'purchased_assets' => PurchasedAssetResource::collection($this->purchasedAssets),
        ];
    }
}
