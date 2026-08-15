<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Assets;

use App\Exceptions\Domain\EntityNotFoundException;

class AssetNotFoundException extends EntityNotFoundException
{
    public function __construct()
    {
        parent::__construct('errors.entities.asset_not_found');
    }
}
