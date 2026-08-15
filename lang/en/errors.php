<?php
declare(strict_types=1);

return [
    'unauthenticated' => 'Authentication is required.',
    'forbidden' => 'You are not allowed to perform this action.',
    'not_found' => 'The requested resource was not found.',
    'bad_request' => 'The request could not be processed.',
    'validation' => 'The given data was invalid.',
    'too_many_requests' => 'Too many requests. Please try again later.',
    'service_unavailable' => 'The service is temporarily unavailable. Please try again later.',
    'entities' => [
        'role_not_found' => 'The ":role" role is not configured in the project.',
    ],
    'permissions' => [
        'denied' => 'You do not have permission to perform this action.',
    ],
    'users' => [
        'account_suspended' => 'Your account has been suspended. Please contact platform support.',
    ],
];
