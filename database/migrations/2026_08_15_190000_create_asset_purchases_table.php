<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('price_cents');
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->timestamp('purchased_at');
            $table->timestamps();

            $table->unique(['buyer_id', 'asset_id']);
            $table->index(['buyer_id', 'purchased_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_purchases');
    }
};
