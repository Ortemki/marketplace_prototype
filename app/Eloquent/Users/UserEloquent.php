<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\Enums\Users\UserStatus;
use App\Models\Users\User;

class UserEloquent
{
    public function __construct(
        private readonly User $model,
    ) {}

    public function create(
        int $roleId,
        string $name,
        string $email,
        string $password,
        UserStatus $status,
    ): User {
        return $this->model->newQuery()->create([
            'role_id' => $roleId,
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'status' => $status,
        ]);
    }

    public function loadAuthRelations(User $user): User
    {
        return $user->load(['role.permissions']);
    }
}
