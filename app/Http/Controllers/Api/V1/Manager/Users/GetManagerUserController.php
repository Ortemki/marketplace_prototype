<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manager\Users;

use App\Eloquent\Users\UserEloquent;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Manager\ManagerUserDetailResource;

class GetManagerUserController extends Controller
{
    public function __construct(
        private readonly UserEloquent $userEloquent,
    ) {}

    public function __invoke(int $user): ManagerUserDetailResource
    {
        return new ManagerUserDetailResource(
            $this->userEloquent->findForManagerOrFail($user),
        );
    }
}
