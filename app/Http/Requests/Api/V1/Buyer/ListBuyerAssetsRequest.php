<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Buyer;

use App\DTOs\Buyer\ListBuyerAssetsDTO;
use App\Enums\Assets\CountryCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ListBuyerAssetsRequest extends FormRequest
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
            'search' => ['nullable', 'string', 'max:255'],
            'country_code' => ['nullable', Rule::enum(CountryCode::class)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'asset_status_id' => ['nullable', 'integer', 'exists:asset_statuses,id'],
            'currency_id' => ['nullable', 'integer', 'exists:currencies,id'],
            'min_price_cents' => ['nullable', 'integer', 'min:0'],
            'max_price_cents' => ['nullable', 'integer', 'min:0'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $min = $this->input('min_price_cents');
            $max = $this->input('max_price_cents');
            $currencyId = $this->input('currency_id');

            if (($min !== null || $max !== null) && $currencyId === null) {
                $validator->errors()->add(
                    'currency_id',
                    __('ui/marketplace.filters.currency_required_for_price'),
                );
            }

            if ($min !== null && $max !== null && (int) $min > (int) $max) {
                $validator->errors()->add(
                    'max_price_cents',
                    __('validation.gte.numeric', [
                        'attribute' => __('ui/marketplace.filters.max_price'),
                        'value' => __('ui/marketplace.filters.min_price'),
                    ]),
                );
            }
        });
    }

    public function getListBuyerAssetsDTO(): ListBuyerAssetsDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        $country = $validated['country_code'] ?? null;

        return new ListBuyerAssetsDTO(
            search: isset($validated['search']) ? (string) $validated['search'] : null,
            countryCode: is_string($country) ? CountryCode::from($country) : null,
            categoryId: isset($validated['category_id']) ? (int) $validated['category_id'] : null,
            assetStatusId: isset($validated['asset_status_id']) ? (int) $validated['asset_status_id'] : null,
            currencyId: isset($validated['currency_id']) ? (int) $validated['currency_id'] : null,
            minPriceCents: isset($validated['min_price_cents']) ? (int) $validated['min_price_cents'] : null,
            maxPriceCents: isset($validated['max_price_cents']) ? (int) $validated['max_price_cents'] : null,
            page: isset($validated['page']) ? (int) $validated['page'] : 1,
            perPage: isset($validated['per_page']) ? (int) $validated['per_page'] : 12,
        );
    }
}
