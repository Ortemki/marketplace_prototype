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
        'buyer_profile_not_found' => 'Your buyer profile could not be found.',
        'seller_profile_not_found' => 'Your seller profile could not be found.',
        'asset_not_found' => 'This asset could not be found or is no longer available.',
        'user_not_found' => 'This user could not be found.',
        'conversation_not_found' => 'This conversation could not be found.',
    ],
    'buyer' => [
        'insufficient_balance' => 'You do not have enough balance in this currency to complete the purchase.',
        'asset_already_purchased' => 'You have already purchased this asset.',
    ],
    'messages' => [
        'recipient_unavailable' => 'The recipient is not available to receive messages right now.',
    ],
    'permissions' => [
        'denied' => 'You do not have permission to perform this action.',
    ],
    'users' => [
        'account_suspended' => 'Your account has been suspended. Please contact platform support.',
    ],
];
