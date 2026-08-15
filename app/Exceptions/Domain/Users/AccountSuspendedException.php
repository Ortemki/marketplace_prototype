<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Users;

use App\Exceptions\Domain\ForbiddenException;

class AccountSuspendedException extends ForbiddenException
{
    public function __construct()
    {
        parent::__construct('errors.users.account_suspended');
    }
}
