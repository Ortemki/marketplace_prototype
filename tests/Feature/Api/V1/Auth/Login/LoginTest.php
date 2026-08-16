<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Auth\Login;

use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    public function test_active_user_can_log_in_and_keep_the_authenticated_session(): void
    {
        $user = $this->createSeller([
            'email' => 'seller@n5deal.test',
            'password' => 'password',
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'remember' => true,
        ]);

        $loginResponse
            ->assertStatus(HttpResponse::HTTP_OK)
            ->assertJson([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_slug' => RoleType::Seller->value,
                'home_url' => '/seller',
            ])
            ->assertJsonPath(
                'permissions',
                $user->role->permissions->pluck('slug')->values()->all(),
            );

        $this->assertAuthenticatedAs($user);

        $this->getJson('/api/v1/auth/me')
            ->assertStatus(HttpResponse::HTTP_OK)
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('role_slug', RoleType::Seller->value);
    }

    /**
     * @param array<string, mixed> $payload
     * @param list<string> $invalidFields
     */
    #[DataProvider('invalidLoginDataProvider')]
    public function test_login_validates_input(
        array $payload,
        array $invalidFields,
    ): void {
        $response = $this->postJson('/api/v1/auth/login', $payload);

        $response
            ->assertStatus(HttpResponse::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors($invalidFields);

        $this->assertGuest();
    }

    public function test_user_cannot_log_in_with_incorrect_credentials(): void
    {
        $user = $this->createBuyer([
            'email' => 'buyer@n5deal.test',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ]);

        $response
            ->assertStatus(HttpResponse::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['email']);

        $this->assertGuest();
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = $this->createBuyer([
            'email' => 'suspended@n5deal.test',
            'password' => 'password',
            'status' => UserStatus::Suspended,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response
            ->assertStatus(HttpResponse::HTTP_FORBIDDEN)
            ->assertExactJson([
                'message' => 'Your account has been suspended. Please contact platform support.',
                'code' => 'account_suspended',
            ]);

        $this->assertGuest();
    }

    /**
     * @return array<string, array{array<string, mixed>, list<string>}>
     */
    public static function invalidLoginDataProvider(): array
    {
        return [
            'email is required' => [
                ['password' => 'password'],
                ['email'],
            ],
            'email must be valid' => [
                ['email' => 'not-an-email', 'password' => 'password'],
                ['email'],
            ],
            'password is required' => [
                ['email' => 'buyer@n5deal.test'],
                ['password'],
            ],
            'remember must be boolean' => [
                [
                    'email' => 'buyer@n5deal.test',
                    'password' => 'password',
                    'remember' => 'yes',
                ],
                ['remember'],
            ],
        ];
    }
}
