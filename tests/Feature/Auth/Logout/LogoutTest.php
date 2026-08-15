<?php
declare(strict_types=1);

namespace Tests\Feature\Auth\Logout;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    public function test_authenticated_user_can_log_out(): void
    {
        $user = $this->createBuyer();

        $this->actingAs($user)
            ->postJson('/api/auth/logout')
            ->assertStatus(HttpResponse::HTTP_NO_CONTENT);

        $this->assertGuest();

        $this->getJson('/api/auth/me')
            ->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    }
}
