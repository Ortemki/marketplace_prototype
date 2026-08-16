<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Manager;

use App\Models\Dictionaries\Category;
use App\Models\Users\BuyerBudget;
use App\Models\Users\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class ManagerUserDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'role' => [
                'slug' => $this->role->slug->value,
                'label' => $this->role->slug->label(),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];

        if ($this->buyerProfile !== null) {
            $data['buyer_profile'] = [
                'bio' => $this->buyerProfile->bio,
                'categories' => $this->buyerProfile->categories->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])->values()->all(),
                'budgets' => $this->buyerProfile->budgets->map(fn (BuyerBudget $budget): array => [
                    'currency_id' => $budget->currency_id,
                    'code' => $budget->currency->code,
                    'symbol' => $budget->currency->symbol,
                    'min_budget_cents' => $budget->min_budget_cents,
                    'max_budget_cents' => $budget->max_budget_cents,
                    'balance_cents' => $budget->balance_cents,
                ])->values()->all(),
            ];
        }

        if ($this->sellerProfile !== null) {
            $data['seller_profile'] = [
                'company_name' => $this->sellerProfile->company_name,
                'description' => $this->sellerProfile->description,
            ];

            $data['assets_count'] = $this->assets_count ?? $this->assets->count();
            $data['recent_assets'] = $this->assets->map(fn ($asset): array => [
                'id' => $asset->id,
                'slug' => $asset->slug,
                'title' => $asset->title,
                'is_visible' => $asset->is_visible,
                'created_at' => $asset->created_at?->toIso8601String(),
            ])->values()->all();
        }

        return $data;
    }
}
