<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

readonly class BuyerBudgetDTO
{
    public function __construct(
        public int $currencyId,
        public ?int $minBudgetCents,
        public ?int $maxBudgetCents,
        public int $balanceCents = 0,
    ) {}
}
