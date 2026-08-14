<?php
declare(strict_types=1);

namespace App\Enums\Assets;

enum AssetStatus: string
{
    case Active = 'active';
    case NotActive = 'not_active';

    public function label(): string
    {
        return __('enums.asset_status.'.$this->value);
    }
}
