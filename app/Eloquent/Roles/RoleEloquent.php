<?php
declare(strict_types=1);

namespace App\Eloquent\Roles;

use App\Enums\Roles\RoleType;
use App\Models\Roles\Role;

class RoleEloquent
{
    public function __construct(
        private readonly Role $model,
    ) {}

    public function findBySlugOrFail(RoleType $slug): Role
    {
        return $this->model->newQuery()
            ->where('slug', $slug->value)
            ->firstOrFail();
    }
}
