<?php
declare(strict_types=1);

namespace App\DTOs\Seller;

readonly class SendSellerMessageDTO
{
    public function __construct(
        public int $buyerId,
        public string $content,
        public ?int $assetId,
    ) {}
}
