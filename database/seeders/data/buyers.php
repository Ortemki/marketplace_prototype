<?php
declare(strict_types=1);

use App\Enums\Users\UserStatus;

return [
    [
        'name' => 'Sophie Laurent',
        'email' => 'buyer1@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Family office acquiring licensed EMIs and payment institutions in the EEA with existing SEPA access.',
            'min_budget_cents' => 2_000_000_00,
            'max_budget_cents' => 50_000_000_00,
            'categories' => ['EMI', 'Payment', 'Fintech'],
        ],
    ],
    [
        'name' => 'Marcus Hale',
        'email' => 'buyer2@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Independent sponsor looking for bolt-on FSP and CASP licences in Africa and the UK.',
            'min_budget_cents' => 500_000_00,
            'max_budget_cents' => 15_000_000_00,
            'categories' => ['Crypto', 'Fintech'],
        ],
    ],
    [
        'name' => 'Priya Shah',
        'email' => 'buyer3@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Crypto treasury vehicle targeting CASP and EMI combinations for on/off-ramp expansion.',
            'min_budget_cents' => 1_000_000_00,
            'max_budget_cents' => 80_000_000_00,
            'categories' => ['Crypto', 'EMI'],
        ],
    ],
    [
        'name' => 'Henrik Vogel',
        'email' => 'buyer4@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'German industrial family office seeking a full banking licence or a well-run private bank in the EU.',
            'min_budget_cents' => 10_000_000_00,
            'max_budget_cents' => 150_000_000_00,
            'categories' => ['Bank'],
        ],
    ],
    [
        'name' => 'Owen Brooks',
        'email' => 'buyer5@n5deal.test',
        'status' => UserStatus::Suspended,
        'profile' => [
            'bio' => 'Early-stage investor interested in small dormant licences. Account suspended pending KYC review.',
            'min_budget_cents' => 5_000_00,
            'max_budget_cents' => 25_000_00,
            'categories' => ['Payment'],
        ],
    ],
];
