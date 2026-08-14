<?php
declare(strict_types=1);

namespace Database\Factories\Users;

use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;
use App\Models\Roles\Role;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => $this->roleId(RoleType::Buyer),
            'name' => fake()->randomElement([
                'Sophie Laurent',
                'Marcus Hale',
                'Priya Shah',
                'Henrik Vogel',
                'Tomas Kazlauskas',
                'Emily Hart',
            ]),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => 'password',
            'status' => UserStatus::Active,
            'remember_token' => Str::random(10),
        ];
    }

    public function buyer(): static
    {
        return $this->state(fn (): array => [
            'role_id' => $this->roleId(RoleType::Buyer),
        ]);
    }

    public function seller(): static
    {
        return $this->state(fn (): array => [
            'role_id' => $this->roleId(RoleType::Seller),
        ]);
    }

    public function manager(): static
    {
        return $this->state(fn (): array => [
            'role_id' => $this->roleId(RoleType::Manager),
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (): array => [
            'status' => UserStatus::Suspended,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (): array => [
            'email_verified_at' => null,
        ]);
    }

    private function roleId(RoleType $roleType): int
    {
        return Role::query()->firstOrCreate(
            ['slug' => $roleType->value],
            ['name' => $roleType->label()],
        )->id;
    }
}
