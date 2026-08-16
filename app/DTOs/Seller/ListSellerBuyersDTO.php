<?php
declare(strict_types=1);

namespace App\DTOs\Seller;

readonly class ListSellerBuyersDTO
{
    public function __construct(
        public ?string $search,
        public ?int $categoryId,
        public int $page,
        public int $perPage,
    ) {}
}
