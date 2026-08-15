<?php
declare(strict_types=1);

namespace App\Support;

use App\Models\Users\User;

class MarketplaceContext
{
    /**
     * @return array<string, mixed>
     */
    public static function forPage(string $page, string $role = 'buyer'): array
    {
        $context = [
            'page' => $page,
            'role' => $role,
        ];

        $user = auth()->user();

        if ($user instanceof User) {
            $user->loadMissing('role');

            $context['user'] = [
                'name' => $user->name,
                'role_slug' => $user->role->slug->value,
            ];
        }

        return $context;
    }
}
