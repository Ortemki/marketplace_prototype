<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\Models\Users\BuyerProfile;
use App\Models\Users\User;

class BuyerProfileEloquent
{
    public function __construct(
        private readonly BuyerProfile $model,
    ) {}

    public function createForUser(User $user): BuyerProfile
    {
        return $this->model->newQuery()->create([
            'user_id' => $user->id,
        ]);
    }
}
