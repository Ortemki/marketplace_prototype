<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Users;

use App\Exceptions\Domain\EntityNotFoundException;

class SellerProfileNotFoundException extends EntityNotFoundException
{
    public function __construct()
    {
        parent::__construct('errors.entities.seller_profile_not_found');
    }
}
