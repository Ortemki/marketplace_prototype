<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->char('country_code', 2);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('license_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('asset_status_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('asking_price_cents');
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('employees_min')->nullable();
            $table->unsignedInteger('employees_max')->nullable();
            $table->unsignedSmallInteger('year_of_issue')->nullable();
            $table->string('regulatory_body')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_validated')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index('asking_price_cents');
            $table->index(['is_visible', 'created_at']);
            $table->index(['is_visible', 'category_id']);
            $table->index(['is_visible', 'country_code']);
        });

        Schema::create('asset_feature', function (Blueprint $table) {
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained()->restrictOnDelete();
            $table->primary(['asset_id', 'feature_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_feature');
        Schema::dropIfExists('assets');
    }
};
