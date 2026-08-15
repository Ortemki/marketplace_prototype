<?php
declare(strict_types=1);

namespace App\Models\Users;

use App\Models\Dictionaries\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $buyer_profile_id
 * @property int $currency_id
 * @property int|null $min_budget_cents
 * @property int|null $max_budget_cents
 * @property int $balance_cents
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read BuyerProfile $buyerProfile
 * @property-read Currency $currency
 */
class BuyerBudget extends Model
{
    protected $fillable = [
        'buyer_profile_id',
        'currency_id',
        'min_budget_cents',
        'max_budget_cents',
        'balance_cents',
    ];

    protected function casts(): array
    {
        return [
            'min_budget_cents' => 'integer',
            'max_budget_cents' => 'integer',
            'balance_cents' => 'integer',
        ];
    }

    public function buyerProfile(): BelongsTo
    {
        return $this->belongsTo(BuyerProfile::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
}
