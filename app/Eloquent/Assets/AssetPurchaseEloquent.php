<?php
declare(strict_types=1);

namespace App\Eloquent\Assets;

use App\DTOs\Buyer\AssetPurchaseQuoteDTO;
use App\Exceptions\Domain\Assets\AssetAlreadyPurchasedException;
use App\Exceptions\Domain\Assets\InsufficientBalanceException;
use App\Models\Assets\Asset;
use App\Models\Assets\AssetPurchase;
use App\Models\Users\BuyerBudget;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AssetPurchaseEloquent
{
    public function __construct(
        private readonly AssetPurchase $model,
    ) {}

    /**
     * @return Collection<int, AssetPurchase>
     */
    public function forBuyer(User $user): Collection
    {
        return $this->model->newQuery()
            ->where('buyer_id', $user->id)
            ->with([
                'asset.category',
                'currency',
            ])
            ->orderByDesc('purchased_at')
            ->get();
    }

    public function hasPurchased(User $user, int $assetId): bool
    {
        return $this->model->newQuery()
            ->where('buyer_id', $user->id)
            ->where('asset_id', $assetId)
            ->exists();
    }

    public function quoteFor(User $user, Asset $asset): AssetPurchaseQuoteDTO
    {
        $balanceCents = $this->balanceForCurrency($user, $asset->currency_id);
        $alreadyPurchased = $this->hasPurchased($user, $asset->id);
        $deficitCents = max(0, $asset->asking_price_cents - $balanceCents);

        return new AssetPurchaseQuoteDTO(
            assetSlug: $asset->slug,
            assetTitle: $asset->title,
            priceCents: $asset->asking_price_cents,
            currencyId: $asset->currency_id,
            currencyCode: $asset->currency->code,
            currencySymbol: $asset->currency->symbol,
            balanceCents: $balanceCents,
            sufficient: ! $alreadyPurchased && $balanceCents >= $asset->asking_price_cents,
            deficitCents: $deficitCents,
            alreadyPurchased: $alreadyPurchased,
        );
    }

    /**
     * @throws InsufficientBalanceException
     * @throws AssetAlreadyPurchasedException
     */
    public function purchase(User $user, Asset $asset): AssetPurchase
    {
        if ($this->hasPurchased($user, $asset->id)) {
            throw new AssetAlreadyPurchasedException();
        }

        $quote = $this->quoteFor($user, $asset);

        if (! $quote->sufficient) {
            throw new InsufficientBalanceException();
        }

        return DB::transaction(function () use ($user, $asset): AssetPurchase {
            $budget = $this->findBudgetForCurrencyOrFail($user, $asset->currency_id);

            $budget->update([
                'balance_cents' => $budget->balance_cents - $asset->asking_price_cents,
            ]);

            $purchase = $this->model->newQuery()->create([
                'buyer_id' => $user->id,
                'asset_id' => $asset->id,
                'price_cents' => $asset->asking_price_cents,
                'currency_id' => $asset->currency_id,
                'purchased_at' => now(),
            ]);

            $asset->update(['is_visible' => false]);

            return $purchase->load([
                'asset.category',
                'currency',
            ]);
        });
    }

    private function balanceForCurrency(User $user, int $currencyId): int
    {
        return (int) ($this->findBudgetForCurrency($user, $currencyId)?->balance_cents ?? 0);
    }

    private function findBudgetForCurrency(User $user, int $currencyId): ?BuyerBudget
    {
        $user->loadMissing('buyerProfile.budgets');

        if ($user->buyerProfile === null) {
            return null;
        }

        return $user->buyerProfile->budgets
            ->firstWhere('currency_id', $currencyId);
    }

    /**
     * @throws InsufficientBalanceException
     */
    private function findBudgetForCurrencyOrFail(User $user, int $currencyId): BuyerBudget
    {
        $budget = $this->findBudgetForCurrency($user, $currencyId);

        if ($budget === null) {
            throw new InsufficientBalanceException();
        }

        return $budget;
    }
}
