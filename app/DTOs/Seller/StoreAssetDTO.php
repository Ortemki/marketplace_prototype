<?php
declare(strict_types=1);

namespace App\DTOs\Seller;

use App\Enums\Assets\CountryCode;

readonly class StoreAssetDTO
{
    /**
     * @param list<int> $featureIds
     */
    public function __construct(
        public string $title,
        public CountryCode $countryCode,
        public int $categoryId,
        public int $licenseTypeId,
        public int $assetStatusId,
        public int $askingPriceCents,
        public int $currencyId,
        public ?int $employeesMin,
        public ?int $employeesMax,
        public ?int $yearOfIssue,
        public ?string $regulatoryBody,
        public ?string $description,
        public array $featureIds,
    ) {}
}
