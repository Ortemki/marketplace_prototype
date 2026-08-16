<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

readonly class BuyerConversationDTO
{
    public function __construct(
        public int $sellerId,
        public string $sellerName,
        public ?string $sellerCompanyName,
        public int $assetId,
        public string $assetSlug,
        public string $assetTitle,
        public string $lastMessagePreview,
        public string $lastMessageAt,
        public bool $lastMessageIsMine,
    ) {}
}
