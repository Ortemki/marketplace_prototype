<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Dictionaries\AssetStatus;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Dictionaries\Feature;
use App\Models\Dictionaries\LicenseType;
use Illuminate\Database\Seeder;

class DictionarySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['EUR' => '€', 'USD' => '$', 'GBP' => '£'] as $code => $symbol) {
            Currency::query()->firstOrCreate(['code' => $code], ['symbol' => $symbol]);
        }

        foreach (['Fintech', 'Bank', 'Payment', 'EMI', 'Crypto'] as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }

        foreach (['FSP', 'EMI', 'Banking License', 'CASP'] as $name) {
            LicenseType::query()->firstOrCreate(['name' => $name]);
        }

        foreach (['SEPA', 'SWIFT', 'Crypto Assets', 'Card Issuing', 'Open Banking', 'IBAN Accounts'] as $name) {
            Feature::query()->firstOrCreate(['name' => $name]);
        }

        foreach (['Active', 'Not active'] as $name) {
            AssetStatus::query()->firstOrCreate(['name' => $name]);
        }
    }
}
