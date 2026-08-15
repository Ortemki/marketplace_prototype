<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Assets;

use App\Models\Assets\Asset;
use App\Models\Dictionaries\Currency;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class BuyerAssetsTest extends TestCase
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

    public function test_buyer_can_list_visible_assets(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => false,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'assets',
                'pagination' => ['current_page', 'last_page', 'per_page', 'total'],
                'filter_options' => ['categories', 'countries', 'statuses', 'currencies'],
            ])
            ->assertJsonCount(1, 'assets');
    }

    public function test_buyer_can_filter_assets_by_category_and_currency_price(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();
        $eur = Currency::query()->where('code', 'EUR')->firstOrFail();

        $matching = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'asking_price_cents' => 5_000_000_00,
            'currency_id' => $eur->id,
        ]);

        AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'asking_price_cents' => 500_000_00,
            'currency_id' => $eur->id,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets?'.http_build_query([
            'category_id' => $matching->category_id,
            'currency_id' => $eur->id,
            'min_price_cents' => 4_000_000_00,
            'max_price_cents' => 6_000_000_00,
        ]));

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'assets')
            ->assertJsonPath('assets.0.slug', $matching->slug);
    }

    public function test_price_filter_requires_currency(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets?min_price_cents=100000');

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['currency_id']);
    }

    public function test_hidden_assets_are_not_listed(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        Asset::query()->delete();

        AssetFactory::new()->for($seller, 'seller')->count(2)->create([
            'is_visible' => true,
        ]);

        AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => false,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.total', 2);
    }

    public function test_buyer_can_view_visible_asset(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'views' => 10,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets/'.$asset->slug);

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('id', $asset->id)
            ->assertJsonPath('slug', $asset->slug)
            ->assertJsonPath('title', $asset->title)
            ->assertJsonPath('views', 11);
    }

    public function test_buyer_cannot_view_hidden_asset(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => false,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets/'.$asset->slug);

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
