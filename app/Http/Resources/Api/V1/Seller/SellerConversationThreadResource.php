<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use App\DTOs\Seller\SellerConversationThreadDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SellerConversationThreadDTO
 */
class SellerConversationThreadResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'messages' => SellerChatMessageResource::collection($this->messages)->resolve(),
            'pagination' => [
                'has_more' => $this->hasMore,
                'next_cursor' => $this->nextCursor,
            ],
        ];
    }
}
