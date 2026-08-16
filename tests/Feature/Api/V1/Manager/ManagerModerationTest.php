<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Manager;

use App\Enums\Users\UserStatus;
use App\Models\Assets\Asset;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class ManagerModerationTest extends TestCase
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

    public function test_manager_can_list_users_and_assets(): void
    {
        $manager = $this->createManager();
        $buyer = $this->createBuyer(['name' => 'Alice Buyer']);
        $seller = $this->createSeller(['name' => 'Bob Seller']);

        AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        $usersResponse = $this->actingAs($manager)->getJson('/api/v1/manager/users');
        $usersResponse
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'users',
                'pagination' => ['current_page', 'last_page', 'per_page', 'total'],
                'filter_options' => ['roles', 'statuses'],
            ])
            ->assertJsonCount(2, 'users');

        $assetsResponse = $this->actingAs($manager)->getJson('/api/v1/manager/assets');
        $assetsResponse
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'assets',
                'pagination' => ['current_page', 'last_page', 'per_page', 'total'],
                'filter_options' => ['categories'],
            ])
            ->assertJsonCount(1, 'assets');
    }

    public function test_manager_can_view_user_detail_and_suspend_account(): void
    {
        $manager = $this->createManager();
        $buyer = $this->createBuyer(['name' => 'Alice Buyer']);

        $this->actingAs($manager)
            ->getJson('/api/v1/manager/users/'.$buyer->id)
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('email', $buyer->email)
            ->assertJsonPath('buyer_profile.bio', $buyer->buyerProfile?->bio);

        $this->actingAs($manager)
            ->patchJson('/api/v1/manager/users/'.$buyer->id.'/status', [
                'status' => UserStatus::Suspended->value,
            ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('status', UserStatus::Suspended->value);

        $this->assertSame(UserStatus::Suspended, $buyer->fresh()?->status);
    }

    public function test_manager_can_hide_asset_and_buyer_no_longer_sees_it(): void
    {
        $manager = $this->createManager();
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        $this->actingAs($manager)
            ->patchJson('/api/v1/manager/assets/'.$asset->id.'/visibility', [
                'is_visible' => false,
            ])
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('is_visible', false);

        $this->assertFalse(Asset::query()->find($asset->id)?->is_visible);

        $this->actingAs($buyer)
            ->getJson('/api/v1/buyer/assets')
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(0, 'assets');
    }
}
