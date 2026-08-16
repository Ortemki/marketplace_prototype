<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Seller;

use App\DTOs\Seller\StoreAssetDTO;
use App\Enums\Assets\CountryCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAssetRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'country_code' => ['required', Rule::enum(CountryCode::class)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'license_type_id' => ['required', 'integer', 'exists:license_types,id'],
            'asset_status_id' => ['required', 'integer', 'exists:asset_statuses,id'],
            'asking_price_cents' => ['required', 'integer', 'min:1'],
            'currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'employees_min' => ['nullable', 'integer', 'min:0'],
            'employees_max' => ['nullable', 'integer', 'min:0'],
            'year_of_issue' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')],
            'regulatory_body' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'feature_ids' => ['present', 'array'],
            'feature_ids.*' => ['integer', 'exists:features,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $min = $this->input('employees_min');
            $max = $this->input('employees_max');

            if ($min !== null && $max !== null && (int) $min > (int) $max) {
                $validator->errors()->add(
                    'employees_max',
                    __('validation.gte.numeric', [
                        'attribute' => __('ui/seller.fields.employees_max'),
                        'value' => __('ui/seller.fields.employees_min'),
                    ]),
                );
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => __('ui/seller.fields.title'),
            'country_code' => __('ui/seller.fields.country'),
            'category_id' => __('ui/seller.fields.category'),
            'license_type_id' => __('ui/seller.fields.license_type'),
            'asset_status_id' => __('ui/seller.fields.status'),
            'asking_price_cents' => __('ui/seller.fields.asking_price'),
            'currency_id' => __('ui/seller.fields.currency'),
            'employees_min' => __('ui/seller.fields.employees_min'),
            'employees_max' => __('ui/seller.fields.employees_max'),
            'year_of_issue' => __('ui/seller.fields.year_of_issue'),
            'regulatory_body' => __('ui/seller.fields.regulatory_body'),
            'description' => __('ui/seller.fields.description'),
            'feature_ids' => __('ui/seller.fields.features'),
        ];
    }

    public function getStoreAssetDTO(): StoreAssetDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        /** @var list<int> $featureIds */
        $featureIds = array_map('intval', $validated['feature_ids']);

        return new StoreAssetDTO(
            title: trim((string) $validated['title']),
            countryCode: CountryCode::from((string) $validated['country_code']),
            categoryId: (int) $validated['category_id'],
            licenseTypeId: (int) $validated['license_type_id'],
            assetStatusId: (int) $validated['asset_status_id'],
            askingPriceCents: (int) $validated['asking_price_cents'],
            currencyId: (int) $validated['currency_id'],
            employeesMin: isset($validated['employees_min']) ? (int) $validated['employees_min'] : null,
            employeesMax: isset($validated['employees_max']) ? (int) $validated['employees_max'] : null,
            yearOfIssue: isset($validated['year_of_issue']) ? (int) $validated['year_of_issue'] : null,
            regulatoryBody: isset($validated['regulatory_body']) ? trim((string) $validated['regulatory_body']) : null,
            description: isset($validated['description']) ? trim((string) $validated['description']) : null,
            featureIds: $featureIds,
        );
    }
}
