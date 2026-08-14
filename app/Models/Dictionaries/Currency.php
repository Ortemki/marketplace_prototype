<?php
declare(strict_types=1);

namespace App\Models\Dictionaries;

use App\Models\Assets\Asset;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $code
 * @property string $symbol
 * @property-read Collection<int, Asset> $assets
 */
class Currency extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'symbol',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}
