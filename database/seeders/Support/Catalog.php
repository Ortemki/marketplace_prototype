<?php
declare(strict_types=1);

namespace Database\Seeders\Support;

use App\Models\Assets\Asset;
use App\Models\Dictionaries\AssetStatus;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Dictionaries\Feature;
use App\Models\Dictionaries\LicenseType;
use App\Models\Roles\Role;
use App\Models\Users\User;
use RuntimeException;

final class Catalog
{
    public static function roleId(string $slug): int
    {
        $id = Role::query()->where('slug', $slug)->value('id');

        return $id ?? throw new RuntimeException("Role [{$slug}] is not seeded.");
    }

    public static function userIdByEmail(string $email): int
    {
        $id = User::query()->where('email', $email)->value('id');

        return $id ?? throw new RuntimeException("User [{$email}] is not seeded.");
    }

    public static function categoryId(string $name): int
    {
        $id = Category::query()->where('name', $name)->value('id');

        return $id ?? throw new RuntimeException("Category [{$name}] is not seeded.");
    }

    public static function licenseTypeId(string $name): int
    {
        $id = LicenseType::query()->where('name', $name)->value('id');

        return $id ?? throw new RuntimeException("License type [{$name}] is not seeded.");
    }

    public static function assetStatusId(string $name): int
    {
        $id = AssetStatus::query()->where('name', $name)->value('id');

        return $id ?? throw new RuntimeException("Asset status [{$name}] is not seeded.");
    }

    public static function currencyId(string $code): int
    {
        $id = Currency::query()->where('code', $code)->value('id');

        return $id ?? throw new RuntimeException("Currency [{$code}] is not seeded.");
    }

    public static function featureId(string $name): int
    {
        $id = Feature::query()->where('name', $name)->value('id');

        return $id ?? throw new RuntimeException("Feature [{$name}] is not seeded.");
    }

    public static function assetIdByTitle(string $title): int
    {
        $id = Asset::query()->where('title', $title)->value('id');

        return $id ?? throw new RuntimeException("Asset [{$title}] is not seeded.");
    }

    public static function assetIdBySlug(string $slug): int
    {
        $id = Asset::query()->where('slug', $slug)->value('id');

        return $id ?? throw new RuntimeException("Asset [{$slug}] is not seeded.");
    }
}
