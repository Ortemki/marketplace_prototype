<?php
declare(strict_types=1);

namespace App\DTOs\Buyer;

use Illuminate\Support\Collection;

readonly class BuyerConversationThreadDTO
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
