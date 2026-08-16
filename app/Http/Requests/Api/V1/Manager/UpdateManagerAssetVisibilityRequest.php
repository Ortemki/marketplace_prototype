<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Manager;

use App\DTOs\Manager\UpdateAssetVisibilityDTO;
use Illuminate\Foundation\Http\FormRequest;

class UpdateManagerAssetVisibilityRequest extends FormRequest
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
            'is_visible' => ['required', 'boolean'],
        ];
    }

    public function getUpdateAssetVisibilityDTO(int $assetId): UpdateAssetVisibilityDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        return new UpdateAssetVisibilityDTO(
            assetId: $assetId,
            isVisible: (bool) $validated['is_visible'],
        );
    }
}
