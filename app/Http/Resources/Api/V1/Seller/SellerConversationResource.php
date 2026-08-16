<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use App\DTOs\Seller\SellerConversationDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SellerConversationDTO
 */
class SellerConversationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'buyer_id' => $this->buyerId,
            'buyer' => [
                'name' => $this->buyerName,
            ],
            'asset' => $this->assetId === null ? null : [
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
