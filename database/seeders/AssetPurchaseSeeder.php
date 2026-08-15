<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Assets\AssetPurchase;
use Database\Seeders\Support\Catalog;
use Illuminate\Database\Seeder;

class AssetPurchaseSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = require database_path('seeders/data/asset_purchases.php');

        foreach ($rows as $row) {
            AssetPurchase::query()->updateOrCreate(
                [
                    'buyer_id' => Catalog::userIdByEmail($row['buyer_email']),
                    'asset_id' => Catalog::assetIdBySlug($row['asset_slug']),
                ],
                [
                    'price_cents' => $row['price_cents'],
                    'currency_id' => Catalog::currencyId($row['currency']),
                    'purchased_at' => $row['purchased_at'],
                ],
            );
        }
    }
}
