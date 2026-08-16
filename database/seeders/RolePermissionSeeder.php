<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Roles\RoleType;
use App\Models\Roles\Permission;
use App\Models\Roles\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'assets.view' => 'View assets',
            'assets.create' => 'Create assets',
            'assets.moderate' => 'Moderate assets',
            'assets.purchase' => 'Purchase assets',
            'buyers.view' => 'View buyers',
            'users.view' => 'View users',
            'users.moderate' => 'Moderate users',
            'messages.send' => 'Send messages',
            'profile.update' => 'Update own profile',
        ];

        foreach ($permissions as $slug => $name) {
            Permission::query()->firstOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $rolePermissions = [
            RoleType::Buyer->value => [
                'assets.view',
                'assets.purchase',
                'profile.update',
                'messages.send',
            ],
            RoleType::Seller->value => [
                'assets.view',
                'assets.create',
                'buyers.view',
                'messages.send',
                'profile.update',
            ],
            RoleType::Manager->value => array_keys($permissions),
        ];

        foreach (RoleType::cases() as $roleType) {
            $role = Role::query()->firstOrCreate(
                ['slug' => $roleType->value],
                ['name' => $roleType->label()],
            );

            $role->permissions()->sync(
                Permission::query()
                    ->whereIn('slug', $rolePermissions[$roleType->value])
                    ->pluck('id')
                    ->all(),
            );
        }
    }
}
