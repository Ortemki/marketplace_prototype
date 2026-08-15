<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Permissions;

use App\Exceptions\Domain\ForbiddenException;

class PermissionDeniedException extends ForbiddenException
{
    public function __construct()
    {
        parent::__construct('errors.permissions.denied');
    }
}
