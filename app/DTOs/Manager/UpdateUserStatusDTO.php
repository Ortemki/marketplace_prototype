<?php
declare(strict_types=1);

namespace App\DTOs\Manager;

use App\Enums\Users\UserStatus;

readonly class UpdateUserStatusDTO
{
    public function __construct(
        public int $userId,
        public UserStatus $status,
    ) {}
}
