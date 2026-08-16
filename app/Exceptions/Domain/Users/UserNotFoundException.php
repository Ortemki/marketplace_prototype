<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Users;

use App\Exceptions\Domain\EntityNotFoundException;

class UserNotFoundException extends EntityNotFoundException
{
    public function __construct()
    {
        parent::__construct('errors.entities.user_not_found');
    }
}
