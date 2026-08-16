<?php
declare(strict_types=1);

namespace App\DTOs\Manager;

use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;

readonly class ListManagerUsersDTO
{
    public function __construct(
        public ?string $search,
        public ?RoleType $roleType,
        public ?UserStatus $status,
        public int $page,
        public int $perPage,
    ) {}
}
