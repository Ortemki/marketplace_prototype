<?php
declare(strict_types=1);

namespace Tests\Feature\Auth\Access;

use App\Enums\Users\UserStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class SuspendedUserAccessTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    public function test_suspended_user_loses_access_with_an_existing_session(): void
    {
        $user = $this->createSeller([
            'status' => UserStatus::Suspended,
        ]);

        $response = $this->actingAs($user)
            ->getJson('/api/auth/me');

        $response
            ->assertStatus(HttpResponse::HTTP_FORBIDDEN)
            ->assertExactJson([
                'message' => 'Your account has been suspended. Please contact platform support.',
            ]);

        $this->assertGuest();
    }
}
