<?php
declare(strict_types=1);

use App\Enums\Users\UserStatus;

return [
    [
        'name' => 'Demo Buyer',
        'email' => 'buyer@mail.com',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Default buyer account for exploring listings, profile settings, and asset purchases.',
            'categories' => ['EMI', 'Payment', 'Fintech'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 1_000_000_00, 'max_budget_cents' => 100_000_000_00, 'balance_cents' => 50_000_000_00],
                ['currency' => 'USD', 'min_budget_cents' => 500_000_00, 'max_budget_cents' => 50_000_000_00, 'balance_cents' => 10_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'Buyer',
        'email' => 'buyer@n5deal.test',
        'password' => 'buyer',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Demo buyer account for exploring listings, profile settings, and asset purchases.',
            'categories' => ['EMI', 'Payment', 'Fintech', 'Bank'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 1_000_000_00, 'max_budget_cents' => 100_000_000_00, 'balance_cents' => 50_000_000_00],
                ['currency' => 'GBP', 'min_budget_cents' => 500_000_00, 'max_budget_cents' => 50_000_000_00, 'balance_cents' => 10_000_000_00],
                ['currency' => 'USD', 'min_budget_cents' => 500_000_00, 'max_budget_cents' => 50_000_000_00, 'balance_cents' => 10_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'Sophie Laurent',
        'email' => 'buyer1@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Family office acquiring licensed EMIs and payment institutions in the EEA with existing SEPA access.',
            'categories' => ['EMI', 'Payment', 'Fintech'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 2_000_000_00, 'max_budget_cents' => 50_000_000_00, 'balance_cents' => 100_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'Marcus Hale',
        'email' => 'buyer2@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Independent sponsor looking for bolt-on FSP and CASP licences in Africa and the UK.',
            'categories' => ['Crypto', 'Fintech'],
            'budgets' => [
                ['currency' => 'GBP', 'min_budget_cents' => 500_000_00, 'max_budget_cents' => 15_000_000_00, 'balance_cents' => 2_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'Priya Shah',
        'email' => 'buyer3@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Crypto treasury vehicle targeting CASP and EMI combinations for on/off-ramp expansion.',
            'categories' => ['Crypto', 'EMI'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 1_000_000_00, 'max_budget_cents' => 80_000_000_00, 'balance_cents' => 20_000_000_00],
                ['currency' => 'USD', 'min_budget_cents' => 1_200_000_00, 'max_budget_cents' => 90_000_000_00, 'balance_cents' => 15_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'Henrik Vogel',
        'email' => 'buyer4@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'German industrial family office seeking a full banking licence or a well-run private bank in the EU.',
            'categories' => ['Bank'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 10_000_000_00, 'max_budget_cents' => 150_000_000_00, 'balance_cents' => 200_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'Owen Brooks',
        'email' => 'buyer5@n5deal.test',
        'status' => UserStatus::Suspended,
        'profile' => [
            'bio' => 'Early-stage investor interested in small dormant licences. Account suspended pending KYC review.',
            'categories' => ['Payment'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 5_000_00, 'max_budget_cents' => 25_000_00, 'balance_cents' => 10_000_00],
            ],
        ],
    ],
];
