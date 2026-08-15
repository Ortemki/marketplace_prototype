<?php
declare(strict_types=1);

namespace Tests\Feature\Api\V1\Auth\Registration;

use App\Enums\Roles\RoleType;
use App\Models\Users\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\Support\CreatesUsers;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    /**
     * @param array<string, mixed> $overrides
     * @param list<string> $invalidFields
     */
    #[DataProvider('invalidRegistrationDataProvider')]
    public function test_registration_validates_input(
        array $overrides,
        array $invalidFields,
    ): void {
        $this->createRole(RoleType::Buyer);

        $response = $this->postJson(
            '/api/v1/auth/register',
            array_merge($this->validPayload(), $overrides),
        );

        $response
            ->assertStatus(HttpResponse::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors($invalidFields);

        $this->assertGuest();
    }

    #[DataProvider('registrableRoleDataProvider')]
    public function test_user_can_register_successfully(
        RoleType $roleType,
        string $profileTable,
        string $otherProfileTable,
    ): void {
        $this->createRole($roleType);

        $payload = array_merge($this->validPayload(), [
            'email' => "new-{$roleType->value}@n5deal.test",
            'role_slug' => $roleType->value,
        ]);
        $response = $this->postJson('/api/v1/auth/register', $payload);

        $user = User::query()
            ->with('role.permissions')
            ->where('email', $payload['email'])
            ->firstOrFail();

        $response
            ->assertStatus(HttpResponse::HTTP_CREATED)
            ->assertJson([
                'id' => $user->id,
                'name' => $payload['name'],
                'email' => $payload['email'],
                'role_slug' => $roleType->value,
                'home_url' => "/{$roleType->value}",
            ])
            ->assertJsonPath(
                'permissions',
                $user->role->permissions->pluck('slug')->values()->all(),
            );

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $payload['email'],
            'role_id' => $user->role_id,
        ]);
        $this->assertDatabaseHas($profileTable, [
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseMissing($otherProfileTable, [
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_register_with_an_existing_email(): void
    {
        $existingUser = $this->createBuyer([
            'email' => 'existing@n5deal.test',
        ]);

        $response = $this->postJson('/api/v1/auth/register', array_merge(
            $this->validPayload(),
            ['email' => $existingUser->email],
        ));

        $response
            ->assertStatus(HttpResponse::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['email']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    /**
     * @return array<string, array{array<string, mixed>, list<string>}>
     */
    public static function invalidRegistrationDataProvider(): array
    {
        return [
            'name is required' => [
                ['name' => ''],
                ['name'],
            ],
            'name is too long' => [
                ['name' => str_repeat('A', 256)],
                ['name'],
            ],
            'email must be valid' => [
                ['email' => 'not-an-email'],
                ['email'],
            ],
            'password must contain at least four characters' => [
                ['password' => 'abc', 'password_confirmation' => 'abc'],
                ['password'],
            ],
            'password confirmation is required' => [
                ['password_confirmation' => null],
                ['password_confirmation'],
            ],
            'password confirmation must match' => [
                ['password_confirmation' => 'different-password'],
                ['password'],
            ],
            'manager cannot self-register' => [
                ['role_slug' => RoleType::Manager->value],
                ['role_slug'],
            ],
        ];
    }

    /**
     * @return array<string, array{RoleType, string, string}>
     */
    public static function registrableRoleDataProvider(): array
    {
        return [
            'buyer' => [
                RoleType::Buyer,
                'buyer_profiles',
                'seller_profiles',
            ],
            'seller' => [
                RoleType::Seller,
                'seller_profiles',
                'buyer_profiles',
            ],
        ];
    }

    /**
     * @return array{name: string, email: string, password: string, password_confirmation: string, role_slug: string}
     */
    private function validPayload(): array
    {
        return [
            'name' => 'New Buyer',
            'email' => 'new-buyer@n5deal.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role_slug' => RoleType::Buyer->value,
        ];
    }
}
