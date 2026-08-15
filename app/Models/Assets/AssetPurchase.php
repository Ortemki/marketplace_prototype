<?php
declare(strict_types=1);

namespace App\Models\Assets;

use App\Models\Dictionaries\Currency;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $buyer_id
 * @property int $asset_id
 * @property int $price_cents
 * @property int $currency_id
 * @property Carbon $purchased_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $buyer
 * @property-read Asset $asset
 * @property-read Currency $currency
 */
class AssetPurchase extends Model
{
    protected $fillable = [
        'buyer_id',
        'asset_id',
        'price_cents',
        'currency_id',
        'purchased_at',
    ];

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'purchased_at' => 'datetime',
        ];
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
}
