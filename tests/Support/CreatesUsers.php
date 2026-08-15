<?php
declare(strict_types=1);

namespace Tests\Support;

use App\Enums\Roles\RoleType;
use App\Models\Roles\Permission;
use App\Models\Roles\Role;
use App\Models\Users\User;

trait CreatesUsers
{
    /**
     * @param array<string, mixed> $attributes
     */
    protected function createUser(
        RoleType $roleType = RoleType::Buyer,
        array $attributes = [],
    ): User {
        $role = $this->createRole($roleType);

        return User::factory()->create(array_merge(
            $attributes,
            ['role_id' => $role->id],
        ));
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function createBuyer(array $attributes = []): User
    {
        return $this->createUser(RoleType::Buyer, $attributes);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function createSeller(array $attributes = []): User
    {
        return $this->createUser(RoleType::Seller, $attributes);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    protected function createManager(array $attributes = []): User
    {
        return $this->createUser(RoleType::Manager, $attributes);
    }

    protected function createRole(RoleType $roleType): Role
    {
        return Role::query()->firstOrCreate(
            ['slug' => $roleType->value],
            ['name' => $roleType->label()],
        );
    }

    protected function grantPermission(User $user, string $slug): Permission
    {
        $permission = Permission::query()->firstOrCreate(
            ['slug' => $slug],
            ['name' => $slug],
        );

        $user->role->permissions()->syncWithoutDetaching($permission);

        return $permission;
    }
}
