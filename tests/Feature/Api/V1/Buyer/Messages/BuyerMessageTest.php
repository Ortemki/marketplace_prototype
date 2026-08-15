<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Messages;

use App\Enums\Users\UserStatus;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class BuyerMessageTest extends TestCase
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

    public function test_buyer_can_send_message_about_visible_asset(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        $response = $this->actingAs($buyer)->postJson('/api/v1/buyer/messages', [
            'asset_slug' => $asset->slug,
            'content' => 'We are interested in this asset and would like to discuss next steps.',
        ]);

        $response
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('asset.slug', $asset->slug);

        $this->assertDatabaseHas('messages', [
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
            'asset_id' => $asset->id,
        ]);
    }
}
