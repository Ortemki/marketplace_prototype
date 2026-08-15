<?php
declare(strict_types=1);

namespace Database\Factories\Assets;

use App\Enums\Assets\CountryCode;
use App\Models\Assets\Asset;
use App\Models\Dictionaries\AssetStatus;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Dictionaries\LicenseType;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Asset>
 */
class AssetFactory extends Factory
{
    protected $model = Asset::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $listing = fake()->randomElement([
            [
                'title' => 'Operational EMI in Lithuania with SEPA',
                'country_code' => CountryCode::LT,
                'category' => 'EMI',
                'license_type' => 'EMI',
                'currency' => 'EUR',
                'regulatory_body' => 'Bank of Lithuania',
                'description' => 'Authorised EMI in Vilnius with live SEPA access and IBAN issuance.',
            ],
            [
                'title' => 'South African FSP Category I',
                'country_code' => CountryCode::ZA,
                'category' => 'Fintech',
                'license_type' => 'FSP',
                'currency' => 'USD',
                'regulatory_body' => 'FSCA',
                'description' => 'Category I FSP with advice permissions and a transferable key individual.',
            ],
            [
                'title' => 'German BaFin-licensed payment institution',
                'country_code' => CountryCode::DE,
                'category' => 'Payment',
                'license_type' => 'EMI',
                'currency' => 'EUR',
                'regulatory_body' => 'BaFin',
                'description' => 'ZAG payment institution in Frankfurt with acquiring and PSD2 interfaces.',
            ],
            [
                'title' => 'UK FCA authorised EMI with e-money permissions',
                'country_code' => CountryCode::GB,
                'category' => 'EMI',
                'license_type' => 'EMI',
                'currency' => 'GBP',
                'regulatory_body' => 'FCA',
                'description' => 'Authorised EMI under the EMRs with UK safeguarding in place.',
            ],
            [
                'title' => 'US MSB with FinCEN registration',
                'country_code' => CountryCode::US,
                'category' => 'Payment',
                'license_type' => 'FSP',
                'currency' => 'USD',
                'regulatory_body' => 'FinCEN / state regulators',
                'description' => 'FinCEN-registered MSB with multi-state money transmitter coverage.',
            ],
        ]);

        $headcount = fake()->randomElement([
            ['min' => 1, 'max' => 9],
            ['min' => 10, 'max' => 49],
            ['min' => 50, 'max' => 199],
            ['min' => 200, 'max' => null],
        ]);

        return [
            'seller_id' => User::factory()->seller(),
            'title' => $listing['title'],
            'slug' => fn (array $attributes): string => Str::slug($attributes['title']).'-'.fake()->unique()->numerify('######'),
            'country_code' => $listing['country_code'],
            'category_id' => $this->namedId(Category::class, $listing['category']),
            'license_type_id' => $this->namedId(LicenseType::class, $listing['license_type']),
            'asset_status_id' => $this->namedId(AssetStatus::class, 'Active'),
            'asking_price_cents' => fake()->randomElement([
                5_000_00,
                890_000_00,
                4_800_000_00,
                12_500_000_00,
                150_000_000_00,
            ]),
            'currency_id' => Currency::query()->firstOrCreate(
                ['code' => $listing['currency']],
                ['symbol' => match ($listing['currency']) {
                    'EUR' => '€',
                    'GBP' => '£',
                    default => '$',
                }],
            )->id,
            'employees_min' => $headcount['min'],
            'employees_max' => $headcount['max'],
            'year_of_issue' => fake()->numberBetween(2012, 2023),
            'regulatory_body' => $listing['regulatory_body'],
            'description' => $listing['description'],
            'is_validated' => true,
            'is_visible' => true,
            'views' => fake()->numberBetween(0, 320),
        ];
    }

    public function cheap(): static
    {
        return $this->state(fn (): array => [
            'asking_price_cents' => 5_000_00,
        ]);
    }

    public function enterprise(): static
    {
        return $this->state(fn (): array => [
            'asking_price_cents' => 150_000_000_00,
        ]);
    }

    public function hidden(): static
    {
        return $this->state(fn (): array => [
            'is_visible' => false,
        ]);
    }

    public function unvalidated(): static
    {
        return $this->state(fn (): array => [
            'is_validated' => false,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'asset_status_id' => $this->namedId(AssetStatus::class, 'Not active'),
        ]);
    }

    public function shortContent(): static
    {
        return $this->state(fn (): array => [
            'title' => 'EMI LT',
            'description' => 'Licensed EMI.',
        ]);
    }

    public function longContent(): static
    {
        return $this->state(fn (): array => [
            'title' => 'Fully operational South African Category I FSP with nationwide advice permissions, an established compliance function, audited financials for five years, and a transferable key-individual arrangement',
            'description' => 'This Category I financial services provider has been advising retail and SME clients across South Africa since 2012. The licence covers securities, participatory interests in collective investment schemes and deposits. A dedicated compliance officer and money-laundering reporting officer are in place, with FAIS and FICA files ready for due diligence.',
        ]);
    }

    /**
     * @param  class-string  $model
     */
    private function namedId(string $model, string $name): int
    {
        return $model::query()->firstOrCreate(['name' => $name])->id;
    }
}
