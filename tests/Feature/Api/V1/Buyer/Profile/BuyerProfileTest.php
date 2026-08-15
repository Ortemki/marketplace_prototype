<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Profile;

use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class BuyerProfileTest extends TestCase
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

    public function test_buyer_can_view_profile(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/profile');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'bio',
                'categories',
                'budgets',
                'purchased_assets',
                'available_categories',
                'available_currencies',
            ]);
    }

    public function test_buyer_can_update_profile_with_categories_and_budgets(): void
    {
        $buyer = $this->createBuyer();
        $categoryIds = Category::query()->pluck('id')->take(2)->all();
        $eur = Currency::query()->where('code', 'EUR')->firstOrFail();

        $response = $this->actingAs($buyer)->putJson('/api/v1/buyer/profile', [
            'bio' => 'Looking for regulated fintech assets in the EU.',
            'category_ids' => $categoryIds,
            'budgets' => [
                [
                    'currency_id' => $eur->id,
                    'min_budget_cents' => 1_000_000_00,
                    'max_budget_cents' => 25_000_000_00,
                ],
            ],
        ]);

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('bio', 'Looking for regulated fintech assets in the EU.')
            ->assertJsonCount(2, 'categories')
            ->assertJsonCount(1, 'budgets')
            ->assertJsonPath('budgets.0.code', 'EUR');

        $this->assertDatabaseHas('buyer_profiles', [
            'user_id' => $buyer->id,
            'bio' => 'Looking for regulated fintech assets in the EU.',
        ]);

        $this->assertDatabaseHas('buyer_budgets', [
            'currency_id' => $eur->id,
            'min_budget_cents' => 1_000_000_00,
            'max_budget_cents' => 25_000_000_00,
        ]);
    }

    public function test_seller_cannot_update_buyer_profile(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->putJson('/api/v1/buyer/profile', [
            'bio' => 'Should fail',
            'category_ids' => [],
            'budgets' => [],
        ]);

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_budget_validation_rejects_max_below_min(): void
    {
        $buyer = $this->createBuyer();
        $eur = Currency::query()->where('code', 'EUR')->firstOrFail();

        $response = $this->actingAs($buyer)->putJson('/api/v1/buyer/profile', [
            'bio' => null,
            'category_ids' => [],
            'budgets' => [
                [
                    'currency_id' => $eur->id,
                    'min_budget_cents' => 5_000_000_00,
                    'max_budget_cents' => 1_000_000_00,
                ],
            ],
        ]);

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['budgets.0.max_budget_cents']);
    }
}
