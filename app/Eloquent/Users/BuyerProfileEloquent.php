<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\DTOs\Buyer\BuyerBudgetDTO;
use App\DTOs\Buyer\UpdateBuyerProfileDTO;
use App\Exceptions\Domain\Users\BuyerProfileNotFoundException;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Users\BuyerProfile;
use App\Models\Users\User;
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

    private function loadDetails(BuyerProfile $profile): BuyerProfile
    {
        return $profile->load([
            'categories' => fn ($query) => $query->orderBy('name'),
            'budgets.currency',
        ]);
    }
}
