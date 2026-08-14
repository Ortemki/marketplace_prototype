<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Messages\Message;
use Database\Seeders\Support\Catalog;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = require database_path('seeders/data/messages.php');

        foreach ($rows as $row) {
            Message::query()->firstOrCreate(
                [
                    'sender_id' => Catalog::userIdByEmail($row['sender_email']),
                    'receiver_id' => Catalog::userIdByEmail($row['receiver_email']),
                    'asset_id' => Catalog::assetIdByTitle($row['asset_title']),
                    'content' => $row['content'],
                ],
            );
        }
    }
}
