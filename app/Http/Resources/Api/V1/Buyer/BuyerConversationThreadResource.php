<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\DTOs\Buyer\BuyerConversationThreadDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BuyerConversationThreadDTO
 */
class BuyerConversationThreadResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'messages' => BuyerChatMessageResource::collection($this->messages)->resolve(),
            'pagination' => [
                'has_more' => $this->hasMore,
                'next_cursor' => $this->nextCursor,
            ],
        ];
    }
}
