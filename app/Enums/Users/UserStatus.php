<?php
declare(strict_types=1);

namespace App\Enums\Users;

enum UserStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';

    public function label(): string
    {
        return __('enums.user_status.'.$this->value);
    }
}
