<?php
declare(strict_types=1);

namespace App\Models\Assets;

use App\Enums\Assets\CountryCode;
use App\Models\Dictionaries\AssetStatus;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Dictionaries\Feature;
use App\Models\Dictionaries\LicenseType;
use App\Models\Messages\Message;
use App\Models\Users\User;
use Database\Factories\Assets\AssetFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $seller_id
 * @property string $title
 * @property string $slug
 * @property CountryCode $country_code
 * @property int $category_id
 * @property int $license_type_id
 * @property int $asset_status_id
 * @property int $asking_price_cents
 * @property int $currency_id
 * @property int|null $employees_min
 * @property int|null $employees_max
 * @property int|null $year_of_issue
 * @property string|null $regulatory_body
 * @property string|null $description
 * @property bool $is_validated
 * @property bool $is_visible
 * @property int $views
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $seller
 * @property-read Category $category
 * @property-read LicenseType $licenseType
 * @property-read AssetStatus $assetStatus
 * @property-read Currency $currency
 * @property-read Collection<int, Feature> $features
 * @property-read Collection<int, Message> $messages
 */
class Asset extends Model
{
    /** @use HasFactory<AssetFactory> */
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'title',
        'slug',
        'country_code',
        'category_id',
        'license_type_id',
        'asset_status_id',
        'asking_price_cents',
        'currency_id',
        'employees_min',
        'employees_max',
        'year_of_issue',
        'regulatory_body',
        'description',
        'is_validated',
        'is_visible',
        'views',
    ];

    protected static function newFactory(): AssetFactory
    {
        return AssetFactory::new();
    }

    protected function casts(): array
    {
        return [
            'country_code' => CountryCode::class,
            'asking_price_cents' => 'integer',
            'employees_min' => 'integer',
            'employees_max' => 'integer',
            'year_of_issue' => 'integer',
            'is_validated' => 'boolean',
            'is_visible' => 'boolean',
            'views' => 'integer',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function licenseType(): BelongsTo
    {
        return $this->belongsTo(LicenseType::class);
    }

    public function assetStatus(): BelongsTo
    {
        return $this->belongsTo(AssetStatus::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'asset_feature');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
