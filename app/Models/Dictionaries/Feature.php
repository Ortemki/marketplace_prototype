<?php
declare(strict_types=1);

namespace App\Models\Dictionaries;

use App\Models\Assets\Asset;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $name
 * @property-read Collection<int, Asset> $assets
 */
class Feature extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    public function assets(): BelongsToMany
    {
        return $this->belongsToMany(Asset::class, 'asset_feature');
    }
}
