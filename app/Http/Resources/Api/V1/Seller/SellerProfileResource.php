<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use App\Models\Users\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SellerProfile
 */
class SellerProfileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'company_name' => $this->company_name,
            'description' => $this->description,
        ];
    }
}
