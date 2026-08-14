<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Roles\RoleType;
use App\Models\Dictionaries\Category;
use App\Models\Users\User;
use Database\Seeders\Support\Catalog;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = 'password';

        foreach ($this->rows('managers') as $row) {
            User::query()->updateOrCreate(
                ['email' => $row['email']],
                [
                    'role_id' => Catalog::roleId(RoleType::Manager->value),
                    'name' => $row['name'],
                    'password' => $password,
                    'status' => $row['status'],
                    'email_verified_at' => now(),
                ],
            );
        }

        foreach ($this->rows('sellers') as $row) {
            $user = User::query()->updateOrCreate(
                ['email' => $row['email']],
                [
                    'role_id' => Catalog::roleId(RoleType::Seller->value),
                    'name' => $row['name'],
                    'password' => $password,
                    'status' => $row['status'],
                    'email_verified_at' => now(),
                ],
            );

            $user->sellerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $row['profile'],
            );
        }

        foreach ($this->rows('buyers') as $row) {
            $profile = $row['profile'];
            $categoryNames = $profile['categories'];
            unset($profile['categories']);

            $user = User::query()->updateOrCreate(
                ['email' => $row['email']],
                [
                    'role_id' => Catalog::roleId(RoleType::Buyer->value),
                    'name' => $row['name'],
                    'password' => $password,
                    'status' => $row['status'],
                    'email_verified_at' => now(),
                ],
            );

            $buyerProfile = $user->buyerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $profile,
            );

            $buyerProfile->categories()->sync(
                Category::query()->whereIn('name', $categoryNames)->pluck('id')->all(),
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rows(string $file): array
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = require database_path("seeders/data/{$file}.php");

        return $rows;
    }
}
