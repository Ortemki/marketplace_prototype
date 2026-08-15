<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\Models\Assets\AssetPurchase;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AssetPurchase
 */
class PurchasedAssetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->asset->slug,
            'title' => $this->asset->title,
            'category' => [
                'name' => $this->asset->category->name,
            ],
            'country_code' => $this->asset->country_code->value,
            'country_label' => $this->asset->country_code->label(),
            'price_cents' => $this->price_cents,
            'currency' => [
                'code' => $this->currency->code,
                'symbol' => $this->currency->symbol,
            ],
            'purchased_at' => $this->purchased_at->toIso8601String(),
        ];
    }
}
