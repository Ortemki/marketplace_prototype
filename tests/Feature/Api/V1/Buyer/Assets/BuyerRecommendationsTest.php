<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Assets;

use App\Models\Dictionaries\Category;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class BuyerRecommendationsTest extends TestCase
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

    public function test_recommendations_are_not_configured_without_preferred_categories(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/recommendations');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('configured', false)
            ->assertJsonCount(0, 'assets');
    }

    public function test_buyer_can_get_preview_recommendations_for_preferred_categories(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();
        $category = Category::query()->where('name', 'EMI')->firstOrFail();
        $otherCategory = Category::query()->where('name', 'Fintech')->firstOrFail();

        $buyer->buyerProfile?->categories()->sync([$category->id]);

        AssetFactory::new()->for($seller, 'seller')->count(3)->create([
            'is_visible' => true,
            'category_id' => $category->id,
        ]);

        AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
            'category_id' => $otherCategory->id,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/recommendations?limit=2');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('configured', true)
            ->assertJsonCount(2, 'assets')
            ->assertJsonPath('pagination.total', 3);

        foreach ($response->json('assets') as $asset) {
            $this->assertSame('EMI', $asset['category']['name']);
        }
    }

    public function test_buyer_can_paginate_all_recommendations(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();
        $category = Category::query()->where('name', 'Payment')->firstOrFail();

        $buyer->buyerProfile?->categories()->sync([$category->id]);

        AssetFactory::new()->for($seller, 'seller')->count(3)->create([
            'is_visible' => true,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/recommendations?per_page=2&page=2');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('configured', true)
            ->assertJsonCount(1, 'assets')
            ->assertJsonPath('pagination.current_page', 2)
            ->assertJsonPath('pagination.total', 3);
    }
}
