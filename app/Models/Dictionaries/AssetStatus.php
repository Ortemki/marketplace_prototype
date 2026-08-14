<?php
declare(strict_types=1);

namespace App\Models\Dictionaries;

use App\Models\Assets\Asset;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property-read Collection<int, Asset> $assets
 */
class AssetStatus extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}
