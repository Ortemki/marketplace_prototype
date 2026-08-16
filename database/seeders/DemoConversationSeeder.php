<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Messages\Message;
use Database\Seeders\Support\Catalog;
use Illuminate\Database\Seeder;

class DemoConversationSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array<string, mixed>> $conversations */
        $conversations = require database_path('seeders/data/demo_conversations.php');

        foreach ($conversations as $conversation) {
            $assetId = Catalog::assetIdBySlug((string) $conversation['asset_slug']);
            $startAt = now()->subDays((int) ($conversation['start_days_ago'] ?? 14));

            /** @var list<array<string, mixed>> $messages */
            $messages = $conversation['messages'];

            foreach ($messages as $messageRow) {
                $createdAt = $startAt->copy()->addHours((int) ($messageRow['hours_after_start'] ?? 0));

                Message::query()->updateOrCreate(
                    [
                        'sender_id' => Catalog::userIdByEmail((string) $messageRow['sender_email']),
                        'receiver_id' => Catalog::userIdByEmail((string) $messageRow['receiver_email']),
                        'asset_id' => $assetId,
                        'content' => (string) $messageRow['content'],
                    ],
                    [
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ],
                );
            }
        }
    }
}
