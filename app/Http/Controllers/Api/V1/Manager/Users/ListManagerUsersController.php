<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manager\Users;

use App\Eloquent\Users\UserEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Manager\ListManagerUsersRequest;
use App\Http\Resources\Api\V1\Manager\ManagerUserListResource;

class ListManagerUsersController extends Controller
{
    public function __construct(
        private readonly UserEloquent $userEloquent,
    ) {}

    public function __invoke(ListManagerUsersRequest $request): ManagerUserListResource
    {
        return new ManagerUserListResource(
            resource: $this->userEloquent->paginateForManager($request->getListManagerUsersDTO()),
            filterOptions: $this->userEloquent->filterOptionsForManager(),
        );
    }
}
