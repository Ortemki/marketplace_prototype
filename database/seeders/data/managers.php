<?php
declare(strict_types=1);

use App\Enums\Users\UserStatus;

return [
    [
        'name' => 'Platform Manager',
        'email' => 'manager@mail.com',
        'status' => UserStatus::Active,
    ],
    [
        'name' => 'Anna Vogel',
        'email' => 'manager@n5deal.test',
        'status' => UserStatus::Active,
    ],
];
