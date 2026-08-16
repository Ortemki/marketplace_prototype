<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use App\Models\Users\BuyerProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BuyerProfile
 */
class SellerBuyerDirectoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->user->id,
            'name' => $this->user->name,
            'categories' => $this->categories->map(fn ($category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values()->all(),
        ];
    }
}
