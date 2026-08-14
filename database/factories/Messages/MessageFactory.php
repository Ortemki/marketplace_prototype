<?php
declare(strict_types=1);

namespace Database\Factories\Messages;

use App\Models\Assets\Asset;
use App\Models\Messages\Message;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sender_id' => User::factory()->buyer(),
            'receiver_id' => User::factory()->seller(),
            'asset_id' => Asset::factory(),
            'content' => fake()->randomElement([
                'Could you share the latest own-funds figure and whether the safeguarding bank would remain after a change of control?',
                'Are the key individuals prepared to stay for 12 months after completion?',
                'Please confirm whether the licence covers exchange only or also custody.',
                'We would like a call this week to discuss change-of-control timing.',
            ]),
        ];
    }
}
