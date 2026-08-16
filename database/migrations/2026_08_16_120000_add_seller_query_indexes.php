<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->index(['seller_id', 'created_at'], 'assets_seller_created_at_index');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index(['sender_id', 'receiver_id', 'asset_id'], 'messages_sender_receiver_asset_index');
            $table->index(['receiver_id', 'sender_id', 'asset_id'], 'messages_receiver_sender_asset_index');
            $table->index(['asset_id', 'id'], 'messages_asset_id_index');
        });

        Schema::table('buyer_category', function (Blueprint $table) {
            $table->index('category_id', 'buyer_category_category_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('buyer_category', function (Blueprint $table) {
            $table->dropIndex('buyer_category_category_id_index');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('messages_sender_receiver_asset_index');
            $table->dropIndex('messages_receiver_sender_asset_index');
            $table->dropIndex('messages_asset_id_index');
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex('assets_seller_created_at_index');
        });
    }
};
