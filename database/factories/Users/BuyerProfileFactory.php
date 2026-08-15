<?php
declare(strict_types=1);

namespace Database\Factories\Users;

use App\Models\Users\BuyerProfile;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BuyerProfile>
 */
class BuyerProfileFactory extends Factory
{
    protected $model = BuyerProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->buyer(),
            'bio' => fake()->randomElement([
                'Family office acquiring licensed EMIs and payment institutions in the EEA.',
                'Independent sponsor looking for bolt-on FSP and CASP licences.',
                'Crypto treasury vehicle targeting on/off-ramp licences.',
                'Industrial family office seeking a full banking licence in the EU.',
            ]),
        ];
    }
}
