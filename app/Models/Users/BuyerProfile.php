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
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $bio
 * @property int|null $min_budget_cents
 * @property int|null $max_budget_cents
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 * @property-read Collection<int, Category> $categories
 */
class BuyerProfile extends Model
{
    /** @use HasFactory<BuyerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'min_budget_cents',
        'max_budget_cents',
    ];

    protected static function newFactory(): BuyerProfileFactory
    {
        return BuyerProfileFactory::new();
    }

    protected function casts(): array
    {
        return [
            'min_budget_cents' => 'integer',
            'max_budget_cents' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'buyer_category');
    }
}
