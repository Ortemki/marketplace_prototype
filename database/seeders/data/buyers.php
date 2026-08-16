<?php
declare(strict_types=1);

use App\Enums\Users\UserStatus;

return [
    [
        'name' => 'Demo Buyer',
        'email' => 'buyer@mail.com',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Primary demo buyer account representing a mid-market private equity group focused on acquiring regulated payment institutions, EMIs, CASPs and small banks across Europe, the UK and selected US corridors. The mandate covers bolt-on acquisitions from EUR 1m to EUR 150m, with particular interest in assets that already have SEPA access, safeguarding arrangements, and a credible change-of-control path with the relevant supervisor. Use this account to explore profile management, recommendations, purchases, and extended seller conversations.',
            'categories' => ['EMI', 'Payment', 'Fintech', 'Bank', 'Crypto'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 1_000_000_00, 'max_budget_cents' => 150_000_000_00, 'balance_cents' => 85_000_000_00],
                ['currency' => 'USD', 'min_budget_cents' => 1_500_000_00, 'max_budget_cents' => 120_000_000_00, 'balance_cents' => 45_000_000_00],
                ['currency' => 'GBP', 'min_budget_cents' => 800_000_00, 'max_budget_cents' => 80_000_000_00, 'balance_cents' => 22_000_000_00],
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
    [
        'name' => 'Elena Kowalski',
        'email' => 'buyer6@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'Polish corporate treasury team seeking payment institution licences for cross-border B2B collections in the EU.',
            'categories' => ['Payment', 'EMI'],
            'budgets' => [
                ['currency' => 'EUR', 'min_budget_cents' => 800_000_00, 'max_budget_cents' => 12_000_000_00, 'balance_cents' => 5_000_000_00],
            ],
        ],
    ],
    [
        'name' => 'James Whitfield',
        'email' => 'buyer7@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'bio' => 'UK-based search fund targeting FCA-regulated EMIs with under EUR 10m in e-money balances and a clean compliance history.',
            'categories' => ['EMI', 'Payment'],
            'budgets' => [
                ['currency' => 'GBP', 'min_budget_cents' => 600_000_00, 'max_budget_cents' => 8_000_000_00, 'balance_cents' => 3_500_000_00],
            ],
        ],
    ],
];
