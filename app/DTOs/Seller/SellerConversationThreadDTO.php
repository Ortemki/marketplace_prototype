<?php
declare(strict_types=1);

namespace App\DTOs\Seller;

use Illuminate\Support\Collection;

readonly class SellerConversationThreadDTO
{
    /**
     * @param Collection<int, \App\Models\Messages\Message> $messages
     */
    public function __construct(
        public Collection $messages,
        public bool $hasMore,
        public ?int $nextCursor,
    ) {}
}
