<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Manager;

use App\Models\Assets\Asset;
use App\Models\Dictionaries\Feature;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Asset
 */
class ManagerAssetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'country_code' => $this->country_code->value,
            'country_label' => $this->country_code->label(),
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ],
            'license_type' => [
                'id' => $this->licenseType->id,
                'name' => $this->licenseType->name,
            ],
            'status' => [
                'id' => $this->assetStatus->id,
                'name' => $this->assetStatus->name,
            ],
            'asking_price_cents' => $this->asking_price_cents,
            'currency' => [
                'id' => $this->currency->id,
                'code' => $this->currency->code,
                'symbol' => $this->currency->symbol,
            ],
            'employees_min' => $this->employees_min,
            'employees_max' => $this->employees_max,
            'year_of_issue' => $this->year_of_issue,
            'regulatory_body' => $this->regulatory_body,
            'description' => $this->description,
            'is_validated' => $this->is_validated,
            'is_visible' => $this->is_visible,
            'views' => $this->views,
            'features' => $this->features
                ->map(fn (Feature $feature): string => $feature->name)
                ->values()
                ->all(),
            'seller' => [
                'id' => $this->seller->id,
                'name' => $this->seller->name,
                'email' => $this->seller->email,
                'company_name' => $this->seller->sellerProfile?->company_name,
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
