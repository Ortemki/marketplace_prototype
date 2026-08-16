<?php
declare(strict_types=1);

namespace App\DTOs\Seller;

readonly class UpdateSellerProfileDTO
{
    public function __construct(
        public string $companyName,
        public ?string $description,
    ) {}
}
