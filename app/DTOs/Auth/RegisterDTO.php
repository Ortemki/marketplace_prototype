<?php
declare(strict_types=1);

namespace App\DTOs\Auth;

use App\Enums\Roles\RoleType;

final readonly class RegisterDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public RoleType $roleType,
    ) {}
}
