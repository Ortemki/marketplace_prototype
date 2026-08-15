<?php
declare(strict_types=1);

use App\Models\Assets\Asset;
use App\Support\Assets\AssetSlugGenerator;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('assets', 'slug')) {
            return;
        }

        Schema::table('assets', function (Blueprint $table): void {
            $table->string('slug')->nullable()->after('title');
        });

        Asset::query()->each(function (Asset $asset): void {
            $asset->forceFill([
                'slug' => AssetSlugGenerator::fromTitle($asset->title, $asset->id),
            ])->save();
        });

        Schema::table('assets', function (Blueprint $table): void {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('assets', 'slug')) {
            return;
        }

        Schema::table('assets', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
