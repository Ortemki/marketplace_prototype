<?php
declare(strict_types=1);

namespace App\Enums\Assets;

enum CountryCode: string
{
    case DE = 'DE';
    case GB = 'GB';
    case LT = 'LT';
    case US = 'US';
    case ZA = 'ZA';

    public function label(): string
    {
        return match ($this) {
            self::DE => 'Germany',
            self::GB => 'United Kingdom',
            self::LT => 'Lithuania',
            self::US => 'United States',
            self::ZA => 'South Africa',
        };
    }
}
