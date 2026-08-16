<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Seller;

use App\DTOs\Seller\UpdateSellerProfileDTO;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSellerProfileRequest extends FormRequest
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
            'company_name' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'company_name' => __('ui/seller.fields.company_name'),
            'description' => __('ui/seller.fields.description'),
        ];
    }

    public function getUpdateSellerProfileDTO(): UpdateSellerProfileDTO
    {
        $description = $this->validated('description');

        return new UpdateSellerProfileDTO(
            companyName: trim((string) $this->validated('company_name')),
            description: is_string($description) ? trim($description) : null,
        );
    }
}
