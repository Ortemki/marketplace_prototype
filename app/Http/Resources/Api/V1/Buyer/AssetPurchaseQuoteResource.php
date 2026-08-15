<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\DTOs\Buyer\AssetPurchaseQuoteDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AssetPurchaseQuoteDTO
 */
class AssetPurchaseQuoteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'asset_slug' => $this->assetSlug,
            'asset_title' => $this->assetTitle,
            'price_cents' => $this->priceCents,
            'currency' => [
                'id' => $this->currencyId,
                'code' => $this->currencyCode,
                'symbol' => $this->currencySymbol,
            ],
            'balance_cents' => $this->balanceCents,
            'sufficient' => $this->sufficient,
            'deficit_cents' => $this->deficitCents,
            'already_purchased' => $this->alreadyPurchased,
        ];
    }
}
