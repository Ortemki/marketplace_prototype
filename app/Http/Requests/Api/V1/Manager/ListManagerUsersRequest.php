<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Manager;

use App\DTOs\Manager\ListManagerUsersDTO;
use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListManagerUsersRequest extends FormRequest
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
            'role' => ['nullable', Rule::enum(RoleType::class)],
            'status' => ['nullable', Rule::enum(UserStatus::class)],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function getListManagerUsersDTO(): ListManagerUsersDTO
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        $role = $validated['role'] ?? null;
        $status = $validated['status'] ?? null;

        return new ListManagerUsersDTO(
            search: isset($validated['search']) ? (string) $validated['search'] : null,
            roleType: is_string($role) ? RoleType::from($role) : null,
            status: is_string($status) ? UserStatus::from($status) : null,
            page: isset($validated['page']) ? (int) $validated['page'] : 1,
            perPage: isset($validated['per_page']) ? (int) $validated['per_page'] : 12,
        );
    }
}
