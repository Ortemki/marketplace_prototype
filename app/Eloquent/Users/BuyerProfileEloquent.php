<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\DTOs\Buyer\BuyerBudgetDTO;
use App\DTOs\Buyer\UpdateBuyerProfileDTO;
use App\DTOs\Seller\ListSellerBuyersDTO;
use App\Enums\Users\UserStatus;
use App\Exceptions\Domain\Users\BuyerProfileNotFoundException;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Users\BuyerProfile;
use App\Models\Users\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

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

    /**
     * @throws BuyerProfileNotFoundException
     */
    public function findForUserOrFail(User $user): BuyerProfile
    {
        $profile = $this->model->newQuery()
            ->where('user_id', $user->id)
            ->first();

        if (! $profile instanceof BuyerProfile) {
            throw new BuyerProfileNotFoundException();
        }

        return $this->loadDetails($profile);
    }

    /**
     * @throws BuyerProfileNotFoundException
     */
    public function updateFromDto(User $user, UpdateBuyerProfileDTO $data): BuyerProfile
    {
        $profile = $this->model->newQuery()
            ->where('user_id', $user->id)
            ->first();

        if (! $profile instanceof BuyerProfile) {
            throw new BuyerProfileNotFoundException();
        }

        DB::transaction(function () use ($profile, $data): void {
            $profile->update([
                'bio' => $data->bio,
            ]);

            $profile->categories()->sync($data->categoryIds);

            $profile->budgets()->delete();

            foreach ($data->budgets as $budget) {
                $profile->budgets()->create([
                    'currency_id' => $budget->currencyId,
                    'min_budget_cents' => $budget->minBudgetCents,
                    'max_budget_cents' => $budget->maxBudgetCents,
                    'balance_cents' => $budget->balanceCents,
                ]);
            }
        });

        return $this->loadDetails($profile->fresh());
    }

    /**
     * @return Collection<int, Category>
     */
    public function allCategories(): Collection
    {
        return Category::query()->orderBy('name')->get();
    }

    /**
     * @return Collection<int, Currency>
     */
    public function allCurrencies(): Collection
    {
        return Currency::query()->orderBy('code')->get();
    }

    public function paginateForSeller(ListSellerBuyersDTO $filters): LengthAwarePaginator
    {
        $query = $this->activeBuyersQuery();

        if ($filters->search !== null && $filters->search !== '') {
            $term = '%'.$filters->search.'%';

            $query->where(function (Builder $builder) use ($term): void {
                $builder
                    ->where('users.name', 'like', $term)
                    ->orWhere('buyer_profiles.bio', 'like', $term);
            });
        }

        if ($filters->categoryId !== null) {
            $query->whereExists(function ($sub) use ($filters): void {
                $sub->selectRaw('1')
                    ->from('buyer_category')
                    ->whereColumn('buyer_category.buyer_profile_id', 'buyer_profiles.id')
                    ->where('buyer_category.category_id', $filters->categoryId);
            });
        }

        return $query
            ->orderBy('users.name')
            ->paginate(
                perPage: $filters->perPage,
                page: $filters->page,
            );
    }

    /**
     * @return array{
     *     categories: list<array{id: int, name: string, count: int}>
     * }
     */
    public function filterOptionsForSeller(): array
    {
        $categories = Category::query()
            ->leftJoin('buyer_category', 'buyer_category.category_id', '=', 'categories.id')
            ->leftJoin('buyer_profiles', 'buyer_profiles.id', '=', 'buyer_category.buyer_profile_id')
            ->leftJoin('users', function ($join): void {
                $join->on('users.id', '=', 'buyer_profiles.user_id')
                    ->where('users.status', UserStatus::Active->value);
            })
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name')
            ->selectRaw('categories.id, categories.name, COUNT(users.id) as buyers_count')
            ->get();

        return [
            'categories' => $categories
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'count' => (int) $category->buyers_count,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @return Builder<BuyerProfile>
     */
    private function activeBuyersQuery(): Builder
    {
        return $this->model->newQuery()
            ->join('users', 'users.id', '=', 'buyer_profiles.user_id')
            ->where('users.status', UserStatus::Active)
            ->select('buyer_profiles.*')
            ->with([
                'user:id,name',
                'categories' => fn ($query) => $query->orderBy('name')->select('categories.id', 'categories.name'),
            ]);
    }

    private function loadDetails(BuyerProfile $profile): BuyerProfile
    {
        return $profile->load([
            'categories' => fn ($query) => $query->orderBy('name'),
            'budgets.currency',
        ]);
    }
}
