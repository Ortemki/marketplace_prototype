<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->unsignedBigInteger('min_budget_cents')->nullable();
            $table->unsignedBigInteger('max_budget_cents')->nullable();
            $table->timestamps();
            $table->index(['min_budget_cents', 'max_budget_cents']);
        });

        Schema::create('seller_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('company_name');
        });

        Schema::create('buyer_category', function (Blueprint $table) {
            $table->foreignId('buyer_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->primary(['buyer_profile_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_category');
        Schema::dropIfExists('seller_profiles');
        Schema::dropIfExists('buyer_profiles');
    }
};
