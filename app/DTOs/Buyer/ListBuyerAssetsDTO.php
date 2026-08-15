<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

use App\Enums\Assets\CountryCode;

readonly class ListBuyerAssetsDTO
{
    public function __construct(
        public ?string $search,
        public ?CountryCode $countryCode,
        public ?int $categoryId,
        public ?int $assetStatusId,
        public ?int $currencyId,
        public ?int $minPriceCents,
        public ?int $maxPriceCents,
        public int $page,
        public int $perPage,
    ) {}
}
