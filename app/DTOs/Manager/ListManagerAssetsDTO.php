<?php
declare(strict_types=1);

namespace App\DTOs\Manager;

readonly class ListManagerAssetsDTO
{
    public function __construct(
        public ?string $search,
        public ?int $categoryId,
        public ?bool $isVisible,
        public int $page,
        public int $perPage,
    ) {}
}
