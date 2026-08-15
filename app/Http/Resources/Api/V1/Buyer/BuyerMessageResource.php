<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\Models\Messages\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Message
 */
class BuyerMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'asset' => [
                'slug' => $this->asset?->slug,
                'title' => $this->asset?->title,
            ],
            'receiver' => [
                'name' => $this->receiver->name,
                'company_name' => $this->receiver->sellerProfile?->company_name,
            ],
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
