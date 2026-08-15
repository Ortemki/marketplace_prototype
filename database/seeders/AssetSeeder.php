<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Assets\Asset;
use Database\Seeders\Support\Catalog;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = require database_path('seeders/data/assets.php');

        foreach ($rows as $row) {
            $featureNames = $row['features'];
            unset($row['features']);

            $asset = Asset::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'title' => $row['title'],
                    'seller_id' => Catalog::userIdByEmail($row['seller_email']),
                    'country_code' => $row['country_code'],
                    'category_id' => Catalog::categoryId($row['category']),
                    'license_type_id' => Catalog::licenseTypeId($row['license_type']),
                    'asset_status_id' => Catalog::assetStatusId($row['asset_status']),
                    'asking_price_cents' => $row['asking_price_cents'],
                    'currency_id' => Catalog::currencyId($row['currency']),
                    'employees_min' => $row['employees_min'],
                    'employees_max' => $row['employees_max'],
                    'year_of_issue' => $row['year_of_issue'],
                    'regulatory_body' => $row['regulatory_body'],
                    'description' => $row['description'],
                    'is_validated' => $row['is_validated'],
                    'is_visible' => $row['is_visible'],
                    'views' => $row['views'],
                ],
            );

            $asset->features()->sync(
                array_map(
                    static fn (string $name): int => Catalog::featureId($name),
                    $featureNames,
                ),
            );
        }
    }
}
