<?php
declare(strict_types=1);

namespace App\Support\Assets;

use App\Models\Assets\Asset;
use Illuminate\Support\Str;

final class AssetSlugGenerator
{
    public static function fromTitle(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'asset';
        }

        $slug = $base;
        $counter = 2;

        while (self::exists($slug, $ignoreId)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private static function exists(string $slug, ?int $ignoreId): bool
    {
        return Asset::query()
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists();
    }
}
