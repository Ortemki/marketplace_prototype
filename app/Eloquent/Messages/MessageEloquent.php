<?php
declare(strict_types=1);

namespace App\Eloquent\Messages;

use App\DTOs\Buyer\SendBuyerMessageDTO;
use App\Enums\Users\UserStatus;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Exceptions\Domain\Messages\RecipientUnavailableException;
use App\Models\Assets\Asset;
use App\Models\Messages\Message;
use App\Models\Users\User;

class MessageEloquent
{
    public function __construct(
        private readonly Message $model,
    ) {}

    /**
     * @throws AssetNotFoundException
     * @throws RecipientUnavailableException
     */
    public function sendFromBuyer(User $buyer, SendBuyerMessageDTO $data): Message
    {
        /** @var Asset|null $asset */
        $asset = Asset::query()
            ->where('slug', $data->assetSlug)
            ->where('is_visible', true)
            ->with(['seller.sellerProfile'])
            ->first();

        if ($asset === null) {
            throw new AssetNotFoundException();
        }

        $seller = $asset->seller;

        if ($seller->status !== UserStatus::Active) {
            throw new RecipientUnavailableException();
        }

        return $this->model->newQuery()->create([
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
            'asset_id' => $asset->id,
            'content' => $data->content,
        ])->load([
            'asset',
            'receiver.sellerProfile',
        ]);
    }
}
