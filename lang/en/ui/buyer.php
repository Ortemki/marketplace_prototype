<?php
declare(strict_types=1);

return [
    'title' => 'Buyer profile',
    'subtitle' => 'Describe your acquisition interests so sellers and matching can work better.',
    'sections' => [
        'interests' => 'Investment interests',
        'categories' => 'Preferred asset categories',
        'budgets' => 'Budget ranges by currency',
        'purchases' => 'Purchased assets',
    ],
    'fields' => [
        'bio' => 'About your investment focus',
        'bio_placeholder' => 'Describe sectors, geographies, deal types, and what you are looking to acquire…',
        'categories_hint' => 'Tap categories that match the assets you want to acquire.',
        'budgets_empty' => 'No budget ranges yet. Add one to help matching in each currency you invest in.',
        'min_budget' => 'Minimum budget',
        'max_budget' => 'Maximum budget',
        'available_balance' => 'Available balance',
        'amount_placeholder' => '1 000 000',
        'currency' => 'Currency',
    ],
    'purchases' => [
        'empty' => 'You have not purchased any assets yet.',
        'purchased_on' => 'Purchased on :date',
        'price_paid' => 'Price paid',
    ],
    'actions' => [
        'save' => 'Save profile',
        'add_budget' => 'Add budget',
        'remove_budget' => 'Remove',
        'retry' => 'Try again',
    ],
    'messages' => [
        'loading' => 'Loading your profile…',
        'saved' => 'Your profile has been updated.',
        'load_error' => 'Could not load your profile. Please try again.',
    ],
    'nav' => [
        'home' => 'Marketplace',
        'profile' => 'My profile',
    ],
];
