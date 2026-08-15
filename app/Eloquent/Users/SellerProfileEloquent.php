<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\Models\Users\SellerProfile;
use App\Models\Users\User;

class SellerProfileEloquent
{
    public function __construct(
        private readonly SellerProfile $model,
    ) {}

    public function createForUser(User $user, string $companyName = ''): SellerProfile
    {
        return $this->model->newQuery()->create([
            'user_id' => $user->id,
            'company_name' => $companyName,
        ]);
    }
}
