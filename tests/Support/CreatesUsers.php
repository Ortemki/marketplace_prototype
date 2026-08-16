<?php
declare(strict_types=1);

namespace Tests\Support;

use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;
use App\Models\Roles\Permission;
use App\Models\Roles\Role;
use App\Models\Users\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Hash;

trait CreatesUsers
{
    protected function createBuyer(array $overrides = []): User
    {
        return $this->createUserWithRole(RoleType::Buyer, $overrides);
    }

    protected function createSeller(array $overrides = []): User
    {
        return $this->createUserWithRole(RoleType::Seller, $overrides);
    }

    protected function createManager(array $overrides = []): User
    {
        return $this->createUserWithRole(RoleType::Manager, $overrides);
    }

    protected function createRole(RoleType $roleType): Role
    {
        $this->seedRoles();

        return Role::query()->where('slug', $roleType)->firstOrFail();
    }

    protected function grantPermission(User $user, string $permissionSlug): void
    {
        $this->seedRoles();

        $permission = Permission::query()->where('slug', $permissionSlug)->firstOrFail();
        $user->role->permissions()->syncWithoutDetaching([$permission->id]);
        $user->unsetRelation('role');
    }

    protected function revokePermission(User $user, string $permissionSlug): void
    {
        $this->seedRoles();

        $permission = Permission::query()->where('slug', $permissionSlug)->firstOrFail();
        $user->role->permissions()->detach($permission->id);
        $user->unsetRelation('role');
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function createUserWithRole(RoleType $roleType, array $overrides = []): User
    {
        $role = $this->createRole($roleType);

        /** @var User $user */
        $user = User::query()->create(array_merge([
            'role_id' => $role->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'status' => UserStatus::Active,
            'email_verified_at' => now(),
        ], $overrides));

        if ($roleType === RoleType::Buyer) {
            $user->buyerProfile()->create([]);
        }

        if ($roleType === RoleType::Seller) {
            $user->sellerProfile()->create([
                'company_name' => fake()->company(),
            ]);
        }

        return $user->fresh(['role.permissions', 'buyerProfile']);
    }

    private function seedRoles(): void
    {
        if (Role::query()->exists()) {
            return;
        }

        $this->seed(RolePermissionSeeder::class);
    }
}
