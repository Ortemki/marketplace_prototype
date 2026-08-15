<?php
declare(strict_types=1);

namespace App\Models\Users;

use App\Enums\Users\UserStatus;
use App\Models\Assets\Asset;
use App\Models\Assets\AssetPurchase;
use App\Models\Messages\Message;
use App\Models\Roles\Role;
use Database\Factories\Users\UserFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $role_id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property UserStatus $status
 * @property string|null $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Role $role
 * @property-read BuyerProfile|null $buyerProfile
 * @property-read SellerProfile|null $sellerProfile
 * @property-read Collection<int, Asset> $assets
 * @property-read Collection<int, Message> $sentMessages
 * @property-read Collection<int, Message> $receivedMessages
 * @property-read Collection<int, AssetPurchase> $assetPurchases
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function buyerProfile(): HasOne
    {
        return $this->hasOne(BuyerProfile::class);
    }

    public function sellerProfile(): HasOne
    {
        return $this->hasOne(SellerProfile::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'seller_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function assetPurchases(): HasMany
    {
        return $this->hasMany(AssetPurchase::class, 'buyer_id');
    }
}
