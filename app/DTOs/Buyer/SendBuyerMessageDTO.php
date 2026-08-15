<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

readonly class SendBuyerMessageDTO
{
    public function __construct(
        public string $assetSlug,
        public string $content,
    ) {}
}
