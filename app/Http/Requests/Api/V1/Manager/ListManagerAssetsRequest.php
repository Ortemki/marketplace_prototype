<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Manager;

use App\DTOs\Manager\ListManagerAssetsDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListManagerAssetsRequest extends FormRequest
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
            'is_visible' => ['nullable', Rule::in(['0', '1', 0, 1, true, false])],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function getListManagerAssetsDTO(): ListManagerAssetsDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        $isVisible = $validated['is_visible'] ?? null;

        return new ListManagerAssetsDTO(
            search: isset($validated['search']) ? (string) $validated['search'] : null,
            categoryId: isset($validated['category_id']) ? (int) $validated['category_id'] : null,
            isVisible: $isVisible !== null ? filter_var($isVisible, FILTER_VALIDATE_BOOLEAN) : null,
            page: isset($validated['page']) ? (int) $validated['page'] : 1,
            perPage: isset($validated['per_page']) ? (int) $validated['per_page'] : 12,
        );
    }
}
