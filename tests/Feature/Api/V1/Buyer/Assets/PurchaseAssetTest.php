<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Assets;

use App\Models\Assets\Asset;
use App\Models\Dictionaries\Currency;
use App\Models\Users\BuyerBudget;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class PurchaseAssetTest extends TestCase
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

    public function test_buyer_can_view_purchase_quote_when_balance_is_sufficient(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();
        $eur = Currency::query()->where('code', 'EUR')->firstOrFail();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'asking_price_cents' => 5_000_000_00,
            'currency_id' => $eur->id,
        ]);

        BuyerBudget::query()->create([
            'buyer_profile_id' => $buyer->buyerProfile->id,
            'currency_id' => $eur->id,
            'balance_cents' => 10_000_000_00,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase-quote');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('sufficient', true)
            ->assertJsonPath('balance_cents', 10_000_000_00)
            ->assertJsonPath('asset_slug', $asset->slug);
    }

    public function test_buyer_cannot_purchase_when_balance_is_insufficient(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();
        $eur = Currency::query()->where('code', 'EUR')->firstOrFail();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'asking_price_cents' => 5_000_000_00,
            'currency_id' => $eur->id,
        ]);

        BuyerBudget::query()->create([
            'buyer_profile_id' => $buyer->buyerProfile->id,
            'currency_id' => $eur->id,
            'balance_cents' => 1_000_000_00,
        ]);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonPath('message', __('errors.buyer.insufficient_balance'));
    }

    public function test_buyer_can_purchase_asset_and_balance_is_deducted(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();
        $eur = Currency::query()->where('code', 'EUR')->firstOrFail();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'asking_price_cents' => 5_000_000_00,
            'currency_id' => $eur->id,
        ]);

        $budget = BuyerBudget::query()->create([
            'buyer_profile_id' => $buyer->buyerProfile->id,
            'currency_id' => $eur->id,
            'balance_cents' => 10_000_000_00,
        ]);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('slug', $asset->slug)
            ->assertJsonPath('price_cents', 5_000_000_00);

        $this->assertDatabaseHas('buyer_budgets', [
            'id' => $budget->id,
            'balance_cents' => 5_000_000_00,
        ]);

        $this->assertFalse(Asset::query()->find($asset->id)?->is_visible);
    }

    public function test_hidden_asset_cannot_be_purchased(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => false,
        ]);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/assets/'.$asset->slug.'/purchase');

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
