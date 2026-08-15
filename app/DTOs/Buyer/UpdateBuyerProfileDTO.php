<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

readonly class UpdateBuyerProfileDTO
{
    /**
     * @param list<int> $categoryIds
     * @param list<BuyerBudgetDTO> $budgets
     */
    public function __construct(
        public ?string $bio,
        public array $categoryIds,
        public array $budgets,
    ) {}
}
