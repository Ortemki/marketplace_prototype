<?php
declare(strict_types=1);

use App\Enums\Users\UserStatus;

return [
    [
        'name' => 'Demo Seller',
        'email' => 'seller@mail.com',
        'status' => UserStatus::Active,
        'profile' => [
            'company_name' => 'N5Deal Demo Capital GmbH',
            'description' => 'Primary demo seller account with a diversified portfolio of regulated financial assets across the EU, UK, US and South Africa. Use this account to review asset publishing, buyer outreach, and long-form listing management. All listings include realistic regulatory context, pricing bands and operational detail suitable for M&A due diligence walkthroughs.',
        ],
    ],
    [
        'name' => 'Tomas Kazlauskas',
        'email' => 'seller1@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'company_name' => 'BalticPay UAB',
            'description' => 'Vilnius-based EMI focused on SEPA instant payments and IBAN issuance for EU fintechs.',
        ],
    ],
    [
        'name' => 'Lerato Nkosi',
        'email' => 'seller2@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'company_name' => 'CapeBridge Capital (Pty) Ltd',
            'description' => 'FSCA-licensed financial services provider offering Category I advice and CASP onboarding in South Africa.',
        ],
    ],
    [
        'name' => 'Jonas Weber',
        'email' => 'seller3@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'company_name' => 'Nordhaus Zahlungen AG',
            'description' => 'BaFin-supervised payment institution in Frankfurt with card acquiring and open-banking connectivity.',
        ],
    ],
    [
        'name' => 'Emily Hart',
        'email' => 'seller4@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'company_name' => 'Thames Electronic Money Ltd',
            'description' => 'FCA-authorised EMI in London with e-money permissions and an established UK safeguarding arrangement.',
        ],
    ],
    [
        'name' => 'Daniel Okonkwo',
        'email' => 'seller5@n5deal.test',
        'status' => UserStatus::Active,
        'profile' => [
            'company_name' => 'Harbor State Payments Inc',
            'description' => 'US money services business with FinCEN registration and multi-state money transmitter coverage.',
        ],
    ],
];
