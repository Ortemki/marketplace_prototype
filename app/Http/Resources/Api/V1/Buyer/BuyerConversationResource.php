<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\DTOs\Buyer\BuyerConversationDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BuyerConversationDTO
 */
class BuyerConversationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'seller_id' => $this->sellerId,
            'seller' => [
                'name' => $this->sellerName,
                'company_name' => $this->sellerCompanyName,
            ],
            'asset' => [
                'id' => $this->assetId,
                'slug' => $this->assetSlug,
                'title' => $this->assetTitle,
            ],
            'last_message' => [
                'preview' => $this->lastMessagePreview,
                'created_at' => $this->lastMessageAt,
                'is_mine' => $this->lastMessageIsMine,
            ],
        ];
    }
}
