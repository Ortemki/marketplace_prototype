<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Auth\Access;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class SuspendedUserAccessTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    public function test_authenticated_user_can_log_out(): void
    {
        $user = $this->createBuyer();

        $this->actingAs($user)
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(HttpResponse::HTTP_NO_CONTENT);

        $this->assertGuest();

        $this->getJson('/api/v1/auth/me')
            ->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    }
}
