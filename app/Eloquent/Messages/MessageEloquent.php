<?php
declare(strict_types=1);

namespace App\Eloquent\Messages;

use App\DTOs\Buyer\BuyerConversationDTO;
use App\DTOs\Buyer\BuyerConversationThreadDTO;
use App\DTOs\Buyer\SendBuyerMessageDTO;
use App\Enums\Users\UserStatus;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Exceptions\Domain\Messages\ConversationNotFoundException;
use App\Exceptions\Domain\Messages\RecipientUnavailableException;
use App\Models\Assets\Asset;
use App\Models\Messages\Message;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MessageEloquent
{
    private const PREVIEW_LENGTH = 120;

    public function __construct(
        private readonly Message $model,
    ) {}

    /**
     * @return Collection<int, BuyerConversationDTO>
     */
    public function conversationsForBuyer(User $buyer): Collection
    {
        $messages = $this->participantQuery($buyer)
            ->whereNotNull('asset_id')
            ->with([
                'asset',
                'sender.sellerProfile',
                'receiver.sellerProfile',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return $messages
            ->groupBy(fn (Message $message): string => $this->conversationKey($buyer, $message))
            ->map(function (Collection $thread) use ($buyer): BuyerConversationDTO {
                /** @var Message $latest */
                $latest = $thread->sortByDesc(fn (Message $message): string => $message->created_at->toIso8601String().$message->id)->first();
                $seller = $this->counterparty($buyer, $latest);

                return new BuyerConversationDTO(
                    sellerId: $seller->id,
                    sellerName: $seller->name,
                    sellerCompanyName: $seller->sellerProfile?->company_name,
                    assetId: (int) $latest->asset_id,
                    assetSlug: $latest->asset?->slug ?? '',
                    assetTitle: $latest->asset?->title ?? '',
                    lastMessagePreview: Str::limit(trim($latest->content), self::PREVIEW_LENGTH),
                    lastMessageAt: $latest->created_at->toIso8601String(),
                    lastMessageIsMine: $latest->sender_id === $buyer->id,
                );
            })
            ->sortByDesc(fn (BuyerConversationDTO $conversation): string => $conversation->lastMessageAt)
            ->values();
    }

    /**
     * @throws ConversationNotFoundException
     */
    public function threadForBuyer(
        User $buyer,
        int $sellerId,
        int $assetId,
        ?int $beforeId = null,
        int $limit = 50,
    ): BuyerConversationThreadDTO {
        if (! $this->buyerParticipatesInConversation($buyer, $sellerId, $assetId)) {
            throw new ConversationNotFoundException();
        }

        $query = $this->threadQuery($buyer, $sellerId, $assetId)
            ->with([
                'sender.sellerProfile',
            ]);

        if ($beforeId !== null) {
            $query->where('id', '<', $beforeId);
        }

        $messages = $query
            ->orderByDesc('id')
            ->limit($limit + 1)
            ->get();

        $hasMore = $messages->count() > $limit;

        if ($hasMore) {
            $messages = $messages->take($limit);
        }

        $ordered = $messages->sortBy('id')->values();
        $nextCursor = $hasMore ? $ordered->first()?->id : null;

        return new BuyerConversationThreadDTO(
            messages: $ordered,
            hasMore: $hasMore,
            nextCursor: $nextCursor,
        );
    }

    /**
     * @throws AssetNotFoundException
     * @throws RecipientUnavailableException
     */
    public function sendFromBuyer(User $buyer, SendBuyerMessageDTO $data): Message
    {
        /** @var Asset|null $asset */
        $asset = Asset::query()
            ->where('slug', $data->assetSlug)
            ->with(['seller.sellerProfile'])
            ->first();

        if ($asset === null) {
            throw new AssetNotFoundException();
        }

        $seller = $asset->seller;

        if ($seller->status !== UserStatus::Active) {
            throw new RecipientUnavailableException();
        }

        $hasExistingThread = $this->buyerParticipatesInConversation($buyer, $seller->id, $asset->id);

        if (! $hasExistingThread && ! $asset->is_visible) {
            throw new AssetNotFoundException();
        }

        return $this->model->newQuery()->create([
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
            'asset_id' => $asset->id,
            'content' => $data->content,
        ])->load([
            'asset',
            'sender.sellerProfile',
            'receiver.sellerProfile',
        ]);
    }

    private function buyerParticipatesInConversation(User $buyer, int $sellerId, int $assetId): bool
    {
        return $this->threadQuery($buyer, $sellerId, $assetId)->exists();
    }

    /**
     * @return Builder<Message>
     */
    private function participantQuery(User $buyer): Builder
    {
        return $this->model->newQuery()
            ->where(function (Builder $query) use ($buyer): void {
                $query
                    ->where('sender_id', $buyer->id)
                    ->orWhere('receiver_id', $buyer->id);
            });
    }

    /**
     * @return Builder<Message>
     */
    private function threadQuery(User $buyer, int $sellerId, int $assetId): Builder
    {
        return $this->model->newQuery()
            ->where('asset_id', $assetId)
            ->where(function (Builder $query) use ($buyer, $sellerId): void {
                $query
                    ->where(function (Builder $inner) use ($buyer, $sellerId): void {
                        $inner
                            ->where('sender_id', $buyer->id)
                            ->where('receiver_id', $sellerId);
                    })
                    ->orWhere(function (Builder $inner) use ($buyer, $sellerId): void {
                        $inner
                            ->where('sender_id', $sellerId)
                            ->where('receiver_id', $buyer->id);
                    });
            });
    }

    private function conversationKey(User $buyer, Message $message): string
    {
        $sellerId = $message->sender_id === $buyer->id
            ? $message->receiver_id
            : $message->sender_id;

        return $sellerId.'-'.$message->asset_id;
    }

    private function counterparty(User $buyer, Message $message): User
    {
        if ($message->sender_id === $buyer->id) {
            return $message->receiver;
        }

        return $message->sender;
    }
}
