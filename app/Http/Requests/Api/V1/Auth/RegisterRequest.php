<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Auth;

use App\DTOs\Auth\RegisterDTO;
use App\Enums\Roles\RoleType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(4), 'confirmed'],
            'password_confirmation' => ['required', 'string'],
            'role_slug' => ['required', Rule::enum(RoleType::class)->only([RoleType::Buyer, RoleType::Seller])],
        ];
    }

    public function getName(): string
    {
        return (string) $this->validated('name');
    }

    public function getEmail(): string
    {
        return (string) $this->validated('email');
    }

    public function getPassword(): string
    {
        return (string) $this->validated('password');
    }

    public function getRoleType(): RoleType
    {
        return RoleType::from((string) $this->validated('role_slug'));
    }

    public function getRegisterDTO(): RegisterDTO
    {
        return new RegisterDTO(
            name: $this->getName(),
            email: $this->getEmail(),
            password: $this->getPassword(),
            roleType: $this->getRoleType(),
        );
    }
}
