<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Buyer\Messages;

use App\Models\Messages\Message;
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
            ->assertJsonPath('is_mine', true);

        $this->assertDatabaseHas('messages', [
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
            'asset_id' => $asset->id,
        ]);
    }

    public function test_buyer_can_list_conversations(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        $this->actingAs($buyer)->postJson('/api/v1/buyer/messages', [
            'asset_slug' => $asset->slug,
            'content' => 'We are interested in this asset and would like to discuss next steps.',
        ]);

        $response = $this->actingAs($buyer)->getJson('/api/v1/buyer/conversations');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1)
            ->assertJsonPath('0.seller_id', $seller->id)
            ->assertJsonPath('0.asset.slug', $asset->slug)
            ->assertJsonPath('0.last_message.is_mine', true);
    }

    public function test_buyer_can_load_conversation_thread_with_cursor_pagination(): void
    {
        $buyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        foreach (range(1, 55) as $index) {
            Message::query()->create([
                'sender_id' => $index % 2 === 0 ? $seller->id : $buyer->id,
                'receiver_id' => $index % 2 === 0 ? $buyer->id : $seller->id,
                'asset_id' => $asset->id,
                'content' => 'Message number '.$index.' in this conversation thread.',
                'created_at' => now()->subMinutes(60 - $index),
                'updated_at' => now()->subMinutes(60 - $index),
            ]);
        }

        $latestPage = $this->actingAs($buyer)->getJson(
            '/api/v1/buyer/conversations/'.$seller->id.'/'.$asset->id.'/messages?limit=50',
        );

        $latestPage
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.has_more', true)
            ->assertJsonCount(50, 'messages')
            ->assertJsonPath('messages.49.content', 'Message number 55 in this conversation thread.');

        $oldestVisibleId = $latestPage->json('messages.0.id');

        $olderPage = $this->actingAs($buyer)->getJson(
            '/api/v1/buyer/conversations/'.$seller->id.'/'.$asset->id.'/messages?limit=50&before_id='.$oldestVisibleId,
        );

        $olderPage
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.has_more', false)
            ->assertJsonCount(5, 'messages')
            ->assertJsonPath('messages.0.content', 'Message number 1 in this conversation thread.');

        $this->assertTrue($olderPage->json('messages.0.id') < $oldestVisibleId);
    }

    public function test_buyer_cannot_open_foreign_conversation(): void
    {
        $buyer = $this->createBuyer();
        $otherBuyer = $this->createBuyer();
        $seller = $this->createSeller();

        $asset = AssetFactory::new()->for($seller, 'seller')->create([
            'is_visible' => true,
        ]);

        Message::query()->create([
            'sender_id' => $otherBuyer->id,
            'receiver_id' => $seller->id,
            'asset_id' => $asset->id,
            'content' => 'Private message from another buyer.',
        ]);

        $response = $this->actingAs($buyer)->getJson(
            '/api/v1/buyer/conversations/'.$seller->id.'/'.$asset->id.'/messages',
        );

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
