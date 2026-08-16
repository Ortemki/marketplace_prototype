<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Manager;

use App\DTOs\Manager\UpdateUserStatusDTO;
use App\Enums\Users\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManagerUserStatusRequest extends FormRequest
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
            'status' => ['required', Rule::enum(UserStatus::class)],
        ];
    }

    public function getUpdateUserStatusDTO(int $userId): UpdateUserStatusDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        return new UpdateUserStatusDTO(
            userId: $userId,
            status: UserStatus::from((string) $validated['status']),
        );
    }
}
