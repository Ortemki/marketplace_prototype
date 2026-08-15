<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Auth;

use App\DTOs\Auth\LoginDTO;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function getEmail(): string
    {
        return (string) $this->validated('email');
    }

    public function getPassword(): string
    {
        return (string) $this->validated('password');
    }

    public function getRemember(): bool
    {
        return (bool) $this->validated('remember', false);
    }

    public function getLoginDTO(): LoginDTO
    {
        return new LoginDTO(
            email: $this->getEmail(),
            password: $this->getPassword(),
            remember: $this->getRemember(),
        );
    }
}
