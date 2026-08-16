<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Seller;

use App\DTOs\Seller\ListSellerBuyersDTO;
use Illuminate\Foundation\Http\FormRequest;

class ListSellerBuyersRequest extends FormRequest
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
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function getListSellerBuyersDTO(): ListSellerBuyersDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        return new ListSellerBuyersDTO(
            search: isset($validated['search']) ? (string) $validated['search'] : null,
            categoryId: isset($validated['category_id']) ? (int) $validated['category_id'] : null,
            page: isset($validated['page']) ? (int) $validated['page'] : 1,
            perPage: isset($validated['per_page']) ? (int) $validated['per_page'] : 12,
        );
    }
}
