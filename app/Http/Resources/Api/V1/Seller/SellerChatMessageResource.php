<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use App\Models\Messages\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Message
 */
class SellerChatMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $userId = $request->user()?->id;

        return [
            'id' => $this->id,
            'content' => $this->content,
            'is_mine' => $userId !== null && $this->sender_id === $userId,
            'sender' => [
                'name' => $this->sender->name,
                'company_name' => $this->sender->sellerProfile?->company_name,
            ],
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
