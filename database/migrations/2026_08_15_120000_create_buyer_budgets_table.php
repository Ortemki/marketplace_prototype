<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('min_budget_cents')->nullable();
            $table->unsignedBigInteger('max_budget_cents')->nullable();
            $table->unsignedBigInteger('balance_cents')->default(0);
            $table->timestamps();

            $table->unique(['buyer_profile_id', 'currency_id']);
        });

        Schema::table('buyer_profiles', function (Blueprint $table) {
            $table->dropIndex(['min_budget_cents', 'max_budget_cents']);
            $table->dropColumn(['min_budget_cents', 'max_budget_cents']);
        });
    }

    public function down(): void
    {
        Schema::table('buyer_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('min_budget_cents')->nullable();
            $table->unsignedBigInteger('max_budget_cents')->nullable();
            $table->index(['min_budget_cents', 'max_budget_cents']);
        });

        Schema::dropIfExists('buyer_budgets');
    }
};
