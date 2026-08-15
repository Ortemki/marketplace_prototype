<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Assets;

use App\Models\Assets\Asset;
use App\Models\Assets\AssetPurchase;
use App\Models\Dictionaries\Currency;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class BuyerAssetPurchaseTest extends TestCase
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

    public function test_buyer_can_get_purchase_quote_when_balance_is_sufficient(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 10_000_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase-quote');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('asset_slug', $asset->slug)
            ->assertJsonPath('price_cents', 2_000_000_00)
            ->assertJsonPath('balance_cents', 10_000_000_00)
            ->assertJsonPath('sufficient', true)
            ->assertJsonPath('already_purchased', false);
    }

    public function test_purchase_quote_marks_already_purchased_assets(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 10_000_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        AssetPurchase::query()->create([
            'buyer_id' => $buyer->id,
            'asset_id' => $asset->id,
            'price_cents' => $asset->asking_price_cents,
            'currency_id' => $asset->currency_id,
            'purchased_at' => now(),
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase-quote');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('already_purchased', true)
            ->assertJsonPath('sufficient', false);
    }

    public function test_buyer_can_purchase_asset_when_balance_is_sufficient(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 10_000_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('slug', $asset->slug)
            ->assertJsonPath('price_cents', 2_000_000_00);

        $this->assertDatabaseHas('asset_purchases', [
            'buyer_id' => $buyer->id,
            'asset_id' => $asset->id,
            'price_cents' => 2_000_000_00,
        ]);

        $this->assertDatabaseHas('buyer_budgets', [
            'buyer_profile_id' => $buyer->buyerProfile?->id,
            'balance_cents' => 8_000_000_00,
        ]);

        $this->assertFalse(Asset::query()->find($asset->id)?->is_visible);
    }

    public function test_buyer_cannot_purchase_asset_with_insufficient_balance(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 100_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
        $this->assertDatabaseCount('asset_purchases', 0);
    }

    public function test_buyer_cannot_purchase_hidden_or_already_sold_asset_again(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 10_000_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response->assertStatus(Response::HTTP_NOT_FOUND);
        $this->assertDatabaseCount('asset_purchases', 1);
    }

    public function test_buyer_cannot_purchase_asset_they_already_own_while_it_is_still_visible(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 10_000_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        AssetPurchase::query()->create([
            'buyer_id' => $buyer->id,
            'asset_id' => $asset->id,
            'price_cents' => $asset->asking_price_cents,
            'currency_id' => $asset->currency_id,
            'purchased_at' => now(),
        ]);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
        $this->assertDatabaseCount('asset_purchases', 1);
    }

    public function test_profile_returns_purchased_assets(): void
    {
        $buyer = $this->createBuyerWithBudget('EUR', 10_000_000_00);
        $asset = $this->createVisibleAsset('EUR', 2_000_000_00);

        $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/profile');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'purchased_assets')
            ->assertJsonPath('purchased_assets.0.slug', $asset->slug);
    }

    private function createBuyerWithBudget(string $currencyCode, int $balanceCents)
    {
        $buyer = $this->createBuyer();
        $currency = Currency::query()->where('code', $currencyCode)->firstOrFail();

        $buyer->buyerProfile?->budgets()->updateOrCreate(
            ['currency_id' => $currency->id],
            [
                'min_budget_cents' => 1_000_000_00,
                'max_budget_cents' => 50_000_000_00,
                'balance_cents' => $balanceCents,
            ],
        );

        return $buyer->fresh(['buyerProfile.budgets']);
    }

    private function createVisibleAsset(string $currencyCode, int $priceCents): Asset
    {
        $seller = $this->createSeller();
        $currency = Currency::query()->where('code', $currencyCode)->firstOrFail();

        return AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'asking_price_cents' => $priceCents,
            'currency_id' => $currency->id,
        ]);
    }
}
