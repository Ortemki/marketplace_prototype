<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Seller\Assets;

use App\Enums\Assets\CountryCode;
use App\Models\Assets\Asset;
use App\Models\Dictionaries\AssetStatus;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Dictionaries\Feature;
use App\Models\Dictionaries\LicenseType;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class SellerAssetsTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            DictionarySeeder::class,
        ]);
    }

    public function test_seller_can_list_own_assets(): void
    {
        $seller = $this->createSeller();
        $otherSeller = $this->createSeller();

        AssetFactory::new()->for($seller, 'seller')->create([
            'title' => 'My EMI Listing',
        ]);

        AssetFactory::new()->for($otherSeller, 'seller')->create([
            'title' => 'Other Listing',
        ]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/assets');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'assets',
                'pagination' => ['current_page', 'last_page', 'per_page', 'total'],
                'form_options' => ['categories', 'license_types', 'statuses', 'currencies', 'countries', 'features'],
            ])
            ->assertJsonCount(1, 'assets')
            ->assertJsonPath('assets.0.title', 'My EMI Listing')
            ->assertJsonPath('pagination.total', 1);
    }

    public function test_seller_sees_empty_assets_list(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/assets');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(0, 'assets')
            ->assertJsonPath('pagination.total', 0);
    }

    public function test_seller_sees_both_visible_and_hidden_own_assets(): void
    {
        $seller = $this->createSeller();

        AssetFactory::new()->for($seller, 'seller')->create([
            'title' => 'Visible Listing',
            'is_visible' => true,
        ]);

        AssetFactory::new()->for($seller, 'seller')->create([
            'title' => 'Hidden Listing',
            'is_visible' => false,
        ]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/assets');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(2, 'assets')
            ->assertJsonPath('pagination.total', 2);
    }

    public function test_seller_asset_list_returns_expected_resource_fields(): void
    {
        $seller = $this->createSeller();

        AssetFactory::new()->for($seller, 'seller')->create([
            'title' => 'Structured Listing',
            'is_visible' => true,
            'is_validated' => true,
        ]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/assets');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'assets' => [
                    [
                        'id',
                        'slug',
                        'title',
                        'country_code',
                        'country_label',
                        'category' => ['id', 'name'],
                        'license_type' => ['id', 'name'],
                        'status' => ['id', 'name'],
                        'asking_price_cents',
                        'currency' => ['id', 'code', 'symbol'],
                        'employees_min',
                        'employees_max',
                        'year_of_issue',
                        'regulatory_body',
                        'description',
                        'is_validated',
                        'is_visible',
                        'views',
                        'features',
                        'created_at',
                    ],
                ],
            ]);
    }

    public function test_seller_assets_support_pagination(): void
    {
        $seller = $this->createSeller();

        AssetFactory::new()->for($seller, 'seller')->count(3)->create();

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/assets?'.http_build_query([
            'page' => 2,
            'per_page' => 1,
        ]));

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.current_page', 2)
            ->assertJsonPath('pagination.per_page', 1)
            ->assertJsonPath('pagination.total', 3)
            ->assertJsonCount(1, 'assets');
    }

    public function test_buyer_cannot_list_seller_assets(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->getJson('/api/v1/seller/assets');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_guest_cannot_list_seller_assets(): void
    {
        $response = $this->getJson('/api/v1/seller/assets');

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_seller_can_create_asset(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload());

        $response
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('title', 'Operational EMI in Lithuania with SEPA')
            ->assertJsonPath('slug', 'operational-emi-in-lithuania-with-sepa')
            ->assertJsonPath('is_validated', false)
            ->assertJsonPath('is_visible', true)
            ->assertJsonPath('views', 0);

        $this->assertDatabaseHas('assets', [
            'seller_id' => $seller->id,
            'title' => 'Operational EMI in Lithuania with SEPA',
            'asking_price_cents' => 4_800_000_00,
        ]);
    }

    public function test_asset_creation_syncs_features(): void
    {
        $seller = $this->createSeller();
        $featureIds = Feature::query()->pluck('id')->take(2)->all();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload([
            'feature_ids' => $featureIds,
        ]));

        $response->assertStatus(Response::HTTP_CREATED);

        $asset = Asset::query()->where('seller_id', $seller->id)->firstOrFail();

        $this->assertEqualsCanonicalizing($featureIds, $asset->fresh()->features->pluck('id')->all());
    }

    public function test_asset_creation_generates_unique_slug_when_title_collides(): void
    {
        $seller = $this->createSeller();

        AssetFactory::new()->for($seller, 'seller')->create([
            'title' => 'Operational EMI in Lithuania with SEPA',
            'slug' => 'operational-emi-in-lithuania-with-sepa',
        ]);

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload());

        $response
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('slug', 'operational-emi-in-lithuania-with-sepa-2');
    }

    public function test_buyer_cannot_create_seller_asset(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->postJson('/api/v1/seller/assets', $this->validAssetPayload());

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_seller_without_assets_create_permission_cannot_create_asset(): void
    {
        $seller = $this->createSeller();
        $this->revokePermission($seller, 'assets.create');

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload());

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_asset_creation_requires_title(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload([
            'title' => '',
        ]));

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_asset_creation_requires_valid_country_code(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload([
            'country_code' => 'XX',
        ]));

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['country_code']);
    }

    public function test_asset_creation_validation_rejects_employees_max_below_min(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/assets', $this->validAssetPayload([
            'employees_min' => 50,
            'employees_max' => 10,
        ]));

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['employees_max']);
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function validAssetPayload(array $overrides = []): array
    {
        $category = Category::query()->where('name', 'EMI')->firstOrFail();
        $licenseType = LicenseType::query()->where('name', 'EMI')->firstOrFail();
        $status = AssetStatus::query()->where('name', 'Active')->firstOrFail();
        $currency = Currency::query()->where('code', 'EUR')->firstOrFail();
        $featureIds = Feature::query()->pluck('id')->take(2)->all();

        return array_merge([
            'title' => 'Operational EMI in Lithuania with SEPA',
            'country_code' => CountryCode::LT->value,
            'category_id' => $category->id,
            'license_type_id' => $licenseType->id,
            'asset_status_id' => $status->id,
            'asking_price_cents' => 4_800_000_00,
            'currency_id' => $currency->id,
            'employees_min' => 10,
            'employees_max' => 49,
            'year_of_issue' => 2018,
            'regulatory_body' => 'Bank of Lithuania',
            'description' => 'Authorised EMI in Vilnius with live SEPA access.',
            'feature_ids' => $featureIds,
        ], $overrides);
    }
}
