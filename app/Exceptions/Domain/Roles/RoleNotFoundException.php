<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Roles;

use App\Enums\Roles\RoleType;
use App\Exceptions\Domain\EntityNotFoundException;
use Throwable;

class RoleNotFoundException extends EntityNotFoundException
{
    public function __construct(RoleType $role, ?Throwable $previous = null)
    {
        parent::__construct(
            messageKey: 'errors.entities.role_not_found',
            messageReplacements: ['role' => $role->value],
            previous: $previous,
        );
    }
}
