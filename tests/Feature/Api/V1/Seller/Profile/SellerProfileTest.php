<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Seller\Profile;

use Database\Seeders\DictionarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class SellerProfileTest extends TestCase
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

    public function test_seller_can_view_profile(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/profile');

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'company_name',
                'description',
            ]);
    }

    public function test_seller_can_update_profile(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->putJson('/api/v1/seller/profile', [
            'company_name' => 'BalticPay UAB',
            'description' => 'Vilnius-based EMI focused on SEPA instant payments.',
        ]);

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('company_name', 'BalticPay UAB')
            ->assertJsonPath('description', 'Vilnius-based EMI focused on SEPA instant payments.');

        $this->assertDatabaseHas('seller_profiles', [
            'user_id' => $seller->id,
            'company_name' => 'BalticPay UAB',
        ]);
    }

    public function test_seller_can_update_profile_with_null_description(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->putJson('/api/v1/seller/profile', [
            'company_name' => 'Nordhaus Zahlungen AG',
            'description' => null,
        ]);

        $response
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('company_name', 'Nordhaus Zahlungen AG')
            ->assertJsonPath('description', null);

        $this->assertDatabaseHas('seller_profiles', [
            'user_id' => $seller->id,
            'company_name' => 'Nordhaus Zahlungen AG',
            'description' => null,
        ]);
    }

    public function test_buyer_cannot_update_seller_profile(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->putJson('/api/v1/seller/profile', [
            'company_name' => 'Should fail',
            'description' => null,
        ]);

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_buyer_cannot_view_seller_profile(): void
    {
        $buyer = $this->createBuyer();

        $response = $this->actingAs($buyer)->getJson('/api/v1/seller/profile');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_guest_cannot_view_seller_profile(): void
    {
        $response = $this->getJson('/api/v1/seller/profile');

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_seller_without_profile_update_permission_cannot_view_profile(): void
    {
        $seller = $this->createSeller();
        $this->revokePermission($seller, 'profile.update');

        $response = $this->actingAs($seller)->getJson('/api/v1/seller/profile');

        $response->assertStatus(Response::HTTP_FORBIDDEN);
    }

    public function test_company_name_validation_rejects_empty_value(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->putJson('/api/v1/seller/profile', [
            'company_name' => '',
            'description' => null,
        ]);

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['company_name']);
    }

    public function test_company_name_validation_rejects_single_character(): void
    {
        $seller = $this->createSeller();

        $response = $this->actingAs($seller)->putJson('/api/v1/seller/profile', [
            'company_name' => 'A',
            'description' => null,
        ]);

        $response
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['company_name']);
    }
}
