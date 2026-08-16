<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\DTOs\Manager\ListManagerUsersDTO;
use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;
use App\Exceptions\Domain\Users\UserNotFoundException;
use App\Models\Users\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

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

    public function paginateForManager(ListManagerUsersDTO $filters): LengthAwarePaginator
    {
        $query = $this->moderatableUsersQuery();

        if ($filters->search !== null && $filters->search !== '') {
            $term = '%'.$filters->search.'%';

            $query->where(function (Builder $builder) use ($term): void {
                $builder
                    ->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term);
            });
        }

        if ($filters->roleType instanceof RoleType) {
            $query->whereHas('role', fn (Builder $roleQuery) => $roleQuery->where('slug', $filters->roleType));
        }

        if ($filters->status instanceof UserStatus) {
            $query->where('status', $filters->status);
        }

        return $query
            ->orderBy('name')
            ->paginate(
                perPage: $filters->perPage,
                page: $filters->page,
            );
    }

    /**
     * @return array{
     *     roles: list<array{slug: string, label: string}>,
     *     statuses: list<array{value: string, label: string}>
     * }
     */
    public function filterOptionsForManager(): array
    {
        return [
            'roles' => [
                ['slug' => RoleType::Buyer->value, 'label' => RoleType::Buyer->label()],
                ['slug' => RoleType::Seller->value, 'label' => RoleType::Seller->label()],
            ],
            'statuses' => collect(UserStatus::cases())
                ->map(fn (UserStatus $status): array => [
                    'value' => $status->value,
                    'label' => $status->label(),
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @throws UserNotFoundException
     */
    public function findForManagerOrFail(int $id): User
    {
        /** @var User|null $user */
        $user = $this->moderatableUsersQuery()
            ->withCount('assets')
            ->where('id', $id)
            ->first();

        if ($user === null) {
            throw new UserNotFoundException();
        }

        return $this->loadManagerDetail($user);
    }

    /**
     * @throws UserNotFoundException
     */
    public function updateStatus(int $id, UserStatus $status): User
    {
        $user = $this->findForManagerOrFail($id);
        $user->update(['status' => $status]);

        return $this->loadManagerDetail($user->fresh());
    }

    /**
     * @return Builder<User>
     */
    private function moderatableUsersQuery(): Builder
    {
        return $this->model->newQuery()
            ->whereHas('role', fn (Builder $query) => $query->whereIn('slug', [
                RoleType::Buyer->value,
                RoleType::Seller->value,
            ]))
            ->with(['role']);
    }

    private function loadManagerDetail(User $user): User
    {
        return $user->load([
            'role',
            'buyerProfile.categories',
            'buyerProfile.budgets.currency',
            'sellerProfile',
            'assets' => fn ($query) => $query->orderByDesc('created_at')->limit(10),
        ]);
    }
}
