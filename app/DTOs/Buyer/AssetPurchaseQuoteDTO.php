<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

readonly class AssetPurchaseQuoteDTO
{
    public function __construct(
        public string $assetSlug,
        public string $assetTitle,
        public int $priceCents,
        public int $currencyId,
        public string $currencyCode,
        public string $currencySymbol,
        public int $balanceCents,
        public bool $sufficient,
        public int $deficitCents,
        public bool $alreadyPurchased,
    ) {}
}
