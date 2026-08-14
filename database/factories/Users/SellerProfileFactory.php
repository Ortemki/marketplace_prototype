<?php
declare(strict_types=1);

namespace Database\Factories\Users;

use App\Models\Users\SellerProfile;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SellerProfile>
 */
class SellerProfileFactory extends Factory
{
    protected $model = SellerProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $company = fake()->randomElement([
            [
                'name' => 'BalticPay UAB',
                'description' => 'Vilnius-based EMI focused on SEPA instant payments and IBAN issuance.',
            ],
            [
                'name' => 'CapeBridge Capital (Pty) Ltd',
                'description' => 'FSCA-licensed financial services provider in South Africa.',
            ],
            [
                'name' => 'Nordhaus Zahlungen AG',
                'description' => 'BaFin-supervised payment institution in Frankfurt.',
            ],
            [
                'name' => 'Thames Electronic Money Ltd',
                'description' => 'FCA-authorised EMI in London with e-money permissions.',
            ],
            [
                'name' => 'Harbor State Payments Inc',
                'description' => 'US money services business with FinCEN registration.',
            ],
        ]);

        return [
            'user_id' => User::factory()->seller(),
            'company_name' => $company['name'],
            'description' => $company['description'],
        ];
    }
}
