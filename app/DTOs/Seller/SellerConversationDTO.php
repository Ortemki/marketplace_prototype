<?php
declare(strict_types=1);

namespace App\DTOs\Seller;

readonly class SellerConversationDTO
{
    public function __construct(
        public int $buyerId,
        public string $buyerName,
        public ?int $assetId,
        public ?string $assetSlug,
        public ?string $assetTitle,
        public string $lastMessagePreview,
        public string $lastMessageAt,
        public bool $lastMessageIsMine,
    ) {}
}
