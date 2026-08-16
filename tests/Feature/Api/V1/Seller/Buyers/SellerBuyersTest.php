<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Seller\Buyers;

use App\Enums\Users\UserStatus;
use App\Models\Dictionaries\Category;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class SellerBuyersTest extends TestCase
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

    public function test_seller_can_list_active_buyers(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer(['name' => 'Anna Investor']);
        $category = Category::query()->where('name', 'EMI')->firstOrFail();

        $buyer->buyerProfile?->categories()->sync([$category->id]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/buyers');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'buyers',
                'pagination' => ['current_page', 'last_page', 'per_page', 'total'],
                'filter_options' => ['categories'],
            ])
            ->assertJsonPath('buyers.0.name', 'Anna Investor')
            ->assertJsonPath('buyers.0.categories.0.name', 'EMI');
    }

    public function test_seller_can_search_buyers_by_name(): void
    {
        $seller = $this->createSeller();
        $this->createBuyer(['name' => 'Anna Investor']);
        $this->createBuyer(['name' => 'Bob Capital']);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/buyers?search=Anna');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'buyers')
            ->assertJsonPath('buyers.0.name', 'Anna Investor');
    }

    public function test_seller_can_filter_buyers_by_category(): void
    {
        $seller = $this->createSeller();
        $category = Category::query()->where('name', 'Fintech')->firstOrFail();
        $otherCategory = Category::query()->where('name', 'Bank')->firstOrFail();

        $matchingBuyer = $this->createBuyer(['name' => 'Matching Buyer']);
        $matchingBuyer->buyerProfile?->categories()->sync([$category->id]);

        $otherBuyer = $this->createBuyer(['name' => 'Other Buyer']);
        $otherBuyer->buyerProfile?->categories()->sync([$otherCategory->id]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/buyers?category_id='.$category->id);

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'buyers')
            ->assertJsonPath('buyers.0.name', 'Matching Buyer');
    }

    public function test_suspended_buyers_are_not_listed(): void
    {
        $seller = $this->createSeller();
        $this->createBuyer(['name' => 'Active Buyer']);
        $this->createBuyer([
            'name' => 'Suspended Buyer',
            'status' => UserStatus::Suspended,
        ]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/buyers');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'buyers')
            ->assertJsonPath('buyers.0.name', 'Active Buyer');
    }

    public function test_seller_buyers_support_pagination(): void
    {
        $seller = $this->createSeller();

        foreach (range(1, 3) as $index) {
            $this->createBuyer(['name' => 'Buyer '.$index]);
        }

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/buyers?'.http_build_query([
            'page' => 2,
            'per_page' => 1,
        ]));

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.current_page', 2)
            ->assertJsonPath('pagination.per_page', 1)
            ->assertJsonPath('pagination.total', 3)
            ->assertJsonCount(1, 'buyers');
    }

    public function test_buyer_cannot_list_seller_buyers_directory(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->getJson('/api/v1/seller/buyers');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_guest_cannot_list_seller_buyers_directory(): void
    {
        $response = $this->getJson('/api/v1/seller/buyers');

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_seller_without_buyers_view_permission_cannot_list_buyers(): void
    {
        $seller = $this->createSeller();
        $this->revokePermission($seller, 'buyers.view');

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/buyers');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }
}
