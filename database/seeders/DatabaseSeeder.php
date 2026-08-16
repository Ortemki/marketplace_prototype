<?php
declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            DictionarySeeder::class,
            UserSeeder::class,
            AssetSeeder::class,
            AssetPurchaseSeeder::class,
            MessageSeeder::class,
            DemoConversationSeeder::class,
        ]);
    }
}
