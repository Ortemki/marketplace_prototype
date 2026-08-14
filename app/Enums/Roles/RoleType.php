<?php
declare(strict_types=1);

namespace App\Enums\Roles;

enum RoleType: string
{
    case Buyer = 'buyer';
    case Seller = 'seller';
    case Manager = 'manager';

    public function label(): string
    {
        return __('enums.role_type.'.$this->value);
    }
}
