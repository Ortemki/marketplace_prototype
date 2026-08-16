<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Seller\Messages;

use App\Models\Messages\Message;
use Database\Factories\Assets\AssetFactory;
use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class SellerMessageTest extends TestCase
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

    public function test_seller_can_send_message_to_buyer(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/messages', [
            'buyer_id' => $buyer->id,
            'content' => 'We believe our EMI listing may match your acquisition interests.',
        ]);

        $response
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('is_mine', true);

        $this->assertDatabaseHas('messages', [
            'sender_id' => $seller->id,
            'receiver_id' => $buyer->id,
            'asset_id' => null,
        ]);
    }

    public function test_seller_can_send_message_linked_to_own_asset(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer();
        $asset = AssetFactory::new()->for($seller, 'seller')->create();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/messages', [
            'buyer_id' => $buyer->id,
            'asset_id' => $asset->id,
            'content' => 'Our listing may be a strong fit for your preferred categories.',
        ]);

        $response->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('messages', [
            'sender_id' => $seller->id,
            'receiver_id' => $buyer->id,
            'asset_id' => $asset->id,
        ]);
    }

    public function test_seller_cannot_link_message_to_foreign_asset(): void
    {
        $seller = $this->createSeller();
        $otherSeller = $this->createSeller();
        $buyer = $this->createBuyer();
        $asset = AssetFactory::new()->for($otherSeller, 'seller')->create();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/messages', [
            'buyer_id' => $buyer->id,
            'asset_id' => $asset->id,
            'content' => 'This should fail because the asset is not mine.',
        ]);

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    public function test_seller_can_list_conversations(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer();
        $asset = AssetFactory::new()->for($seller, 'seller')->create();

        $this->actingAs($seller)->postJson('/api/v1/seller/messages', [
            'buyer_id' => $buyer->id,
            'asset_id' => $asset->id,
            'content' => 'We believe our EMI listing may match your acquisition interests.',
        ]);

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/conversations');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1)
            ->assertJsonPath('0.buyer_id', $buyer->id)
            ->assertJsonPath('0.asset.slug', $asset->slug)
            ->assertJsonPath('0.last_message.is_mine', true);
    }

    public function test_seller_can_load_conversation_thread_with_cursor_pagination(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer();
        $asset = AssetFactory::new()->for($seller, 'seller')->create();

        foreach (range(1, 55) as $index) {
            Message::query()->create([
                'sender_id' => $index % 2 === 0 ? $buyer->id : $seller->id,
                'receiver_id' => $index % 2 === 0 ? $seller->id : $buyer->id,
                'asset_id' => $asset->id,
                'content' => 'Message number '.$index.' in this seller conversation thread.',
                'created_at' => now()->subMinutes(60 - $index),
                'updated_at' => now()->subMinutes(60 - $index),
            ]);
        }

        $latestPage = $this->actingAs($seller)->getJson(
            '/api/v1/seller/conversations/'.$buyer->id.'/'.$asset->id.'/messages?limit=50',
        );

        $latestPage
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.has_more', true)
            ->assertJsonCount(50, 'messages')
            ->assertJsonPath('messages.49.content', 'Message number 55 in this seller conversation thread.');

        $oldestVisibleId = $latestPage->json('messages.0.id');

        $olderPage = $this->actingAs($seller)->getJson(
            '/api/v1/seller/conversations/'.$buyer->id.'/'.$asset->id.'/messages?limit=50&before_id='.$oldestVisibleId,
        );

        $olderPage
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('pagination.has_more', false)
            ->assertJsonCount(5, 'messages')
            ->assertJsonPath('messages.0.content', 'Message number 1 in this seller conversation thread.');

        $this->assertTrue($olderPage->json('messages.0.id') < $oldestVisibleId);
    }

    public function test_seller_can_load_general_inquiry_thread_without_asset(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer();

        Message::query()->create([
            'sender_id' => $seller->id,
            'receiver_id' => $buyer->id,
            'asset_id' => null,
            'content' => 'Initial outreach from seller to buyer.',
        ]);

        $response = $this->actingAs($seller)->getJson(
            '/api/v1/seller/conversations/'.$buyer->id.'/0/messages',
        );

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.content', 'Initial outreach from seller to buyer.');
    }

    public function test_seller_cannot_open_foreign_conversation(): void
    {
        $seller = $this->createSeller();
        $otherSeller = $this->createSeller();
        $buyer = $this->createBuyer();
        $asset = AssetFactory::new()->for($otherSeller, 'seller')->create();

        Message::query()->create([
            'sender_id' => $otherSeller->id,
            'receiver_id' => $buyer->id,
            'asset_id' => $asset->id,
            'content' => 'Private message from another seller.',
        ]);

        $response = $this->actingAs($seller)->getJson(
            '/api/v1/seller/conversations/'.$buyer->id.'/'.$asset->id.'/messages',
        );

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    public function test_buyer_cannot_send_seller_message(): void
    {
        $buyer = $this->createBuyer();
        $otherBuyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->postJson('/api/v1/seller/messages', [
            'buyer_id' => $otherBuyer->id,
            'content' => 'Buyers should not use seller messaging endpoints.',
        ]);

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_guest_cannot_send_seller_message(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->postJson('/api/v1/seller/messages', [
            'buyer_id' => $buyer->id,
            'content' => 'Guests should not be able to send seller messages.',
        ]);

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_message_validation_requires_minimum_content_length(): void
    {
        $seller = $this->createSeller();
        $buyer = $this->createBuyer();

        $response = $this->actingAs($seller)->postJson('/api/v1/seller/messages', [
            'buyer_id' => $buyer->id,
            'content' => 'Too short',
        ]);

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['content']);
    }
}
