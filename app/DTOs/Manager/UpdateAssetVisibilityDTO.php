<?php
declare(strict_types=1);

namespace App\DTOs\Manager;

readonly class UpdateAssetVisibilityDTO
{
    public function __construct(
        public int $assetId,
        public bool $isVisible,
    ) {}
}
