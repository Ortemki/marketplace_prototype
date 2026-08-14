<?php
declare(strict_types=1);

namespace App\Models\Dictionaries;

use App\Models\Assets\Asset;
use App\Models\Users\BuyerProfile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property-read Collection<int, Asset> $assets
 * @property-read Collection<int, BuyerProfile> $buyerProfiles
 */
class Category extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function buyerProfiles(): BelongsToMany
    {
        return $this->belongsToMany(BuyerProfile::class, 'buyer_category');
    }
}
