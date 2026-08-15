<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Buyer;

use App\DTOs\Buyer\BuyerBudgetDTO;
use App\DTOs\Buyer\UpdateBuyerProfileDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateBuyerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bio' => ['nullable', 'string', 'max:5000'],
            'category_ids' => ['present', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'budgets' => ['present', 'array'],
            'budgets.*.currency_id' => ['required', 'integer', 'exists:currencies,id', 'distinct'],
            'budgets.*.min_budget_cents' => ['nullable', 'integer', 'min:0'],
            'budgets.*.max_budget_cents' => ['nullable', 'integer', 'min:0'],
            'budgets.*.balance_cents' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->input('budgets', []) as $index => $budget) {
                if (! is_array($budget)) {
                    continue;
                }

                $min = $budget['min_budget_cents'] ?? null;
                $max = $budget['max_budget_cents'] ?? null;

                if ($min !== null && $max !== null && (int) $min > (int) $max) {
                    $validator->errors()->add(
                        "budgets.{$index}.max_budget_cents",
                        __('validation.gte.numeric', [
                            'attribute' => __('ui/buyer.fields.max_budget'),
                            'value' => __('ui/buyer.fields.min_budget'),
                        ]),
                    );
                }
            }
        });
    }

    public function getUpdateBuyerProfileDTO(): UpdateBuyerProfileDTO
    {
        /** @var list<int> $categoryIds */
        $categoryIds = array_map('intval', $this->validated('category_ids'));

        $budgets = [];

        foreach ($this->validated('budgets') as $row) {
            $budgets[] = new BuyerBudgetDTO(
                currencyId: (int) $row['currency_id'],
                minBudgetCents: isset($row['min_budget_cents']) ? (int) $row['min_budget_cents'] : null,
                maxBudgetCents: isset($row['max_budget_cents']) ? (int) $row['max_budget_cents'] : null,
                balanceCents: isset($row['balance_cents']) ? (int) $row['balance_cents'] : 0,
            );
        }

        $bio = $this->validated('bio');

        return new UpdateBuyerProfileDTO(
            bio: is_string($bio) ? $bio : null,
            categoryIds: $categoryIds,
            budgets: $budgets,
        );
    }
}
