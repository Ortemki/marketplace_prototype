<?php
declare(strict_types=1);

namespace App\Models\Users;

use App\Models\Dictionaries\Category;
use Database\Factories\Users\BuyerProfileFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $bio
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 * @property-read Collection<int, Category> $categories
 * @property-read Collection<int, BuyerBudget> $budgets
 */
class BuyerProfile extends Model
{
    /** @use HasFactory<BuyerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
    ];

    protected static function newFactory(): BuyerProfileFactory
    {
        return BuyerProfileFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'buyer_category');
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(BuyerBudget::class);
    }
}
