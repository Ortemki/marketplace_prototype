<?php
declare(strict_types=1);

namespace App\Eloquent\Roles;

use App\Enums\Roles\RoleType;
use App\Exceptions\Domain\Roles\RoleNotFoundException;
use App\Models\Roles\Role;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RoleEloquent
{
    public function __construct(
        private readonly Role $model,
    ) {}

    /**
     * @throws RoleNotFoundException
     */
    public function findBySlugOrFail(RoleType $slug): Role
    {
        try {
            return $this->model->newQuery()
                ->where('slug', $slug->value)
                ->firstOrFail();
        } catch (ModelNotFoundException $exception) {
            throw new RoleNotFoundException($slug, $exception);
        }
    }
}
