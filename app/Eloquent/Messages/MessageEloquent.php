<?php
declare(strict_types=1);

namespace App\Eloquent\Messages;

use App\DTOs\Buyer\BuyerConversationDTO;
use App\DTOs\Buyer\BuyerConversationThreadDTO;
use App\DTOs\Buyer\SendBuyerMessageDTO;
use App\DTOs\Seller\SellerConversationDTO;
use App\DTOs\Seller\SellerConversationThreadDTO;
use App\DTOs\Seller\SendSellerMessageDTO;
use App\Enums\Roles\RoleType;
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

    /**
     * @return Collection<int, SellerConversationDTO>
     */
    public function conversationsForSeller(User $seller): Collection
    {
        $sellerId = $seller->id;

        $latestIds = $this->sellerParticipantQuery($seller)
            ->selectRaw('MAX(id) as id')
            ->groupByRaw(
                'CASE WHEN sender_id = '.(int) $sellerId.' THEN receiver_id ELSE sender_id END, COALESCE(asset_id, 0)',
            )
            ->pluck('id');

        if ($latestIds->isEmpty()) {
            return collect();
        }

        return $this->model->newQuery()
            ->whereIn('id', $latestIds)
            ->with([
                'asset:id,slug,title',
                'sender:id,name',
                'receiver:id,name',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(function (Message $latest) use ($seller): SellerConversationDTO {
                $buyer = $this->sellerCounterparty($seller, $latest);

                return new SellerConversationDTO(
                    buyerId: $buyer->id,
                    buyerName: $buyer->name,
                    assetId: $latest->asset_id,
                    assetSlug: $latest->asset?->slug,
                    assetTitle: $latest->asset?->title,
                    lastMessagePreview: Str::limit(trim($latest->content), self::PREVIEW_LENGTH),
                    lastMessageAt: $latest->created_at->toIso8601String(),
                    lastMessageIsMine: $latest->sender_id === $seller->id,
                );
            })
            ->values();
    }

    /**
     * @throws ConversationNotFoundException
     */
    public function threadForSeller(
        User $seller,
        int $buyerId,
        int $assetRouteKey,
        ?int $beforeId = null,
        int $limit = 50,
    ): SellerConversationThreadDTO {
        $assetId = $this->resolveAssetIdFromRouteKey($assetRouteKey);

        if (! $this->sellerParticipatesInConversation($seller, $buyerId, $assetId)) {
            throw new ConversationNotFoundException();
        }

        $query = $this->sellerThreadQuery($seller, $buyerId, $assetId)
            ->with([
                'sender:id,name',
                'sender.sellerProfile:id,user_id,company_name',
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

        return new SellerConversationThreadDTO(
            messages: $ordered,
            hasMore: $hasMore,
            nextCursor: $nextCursor,
        );
    }

    /**
     * @throws RecipientUnavailableException
     * @throws AssetNotFoundException
     */
    public function sendFromSeller(User $seller, SendSellerMessageDTO $data): Message
    {
        $buyer = User::query()
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->where('users.id', $data->buyerId)
            ->where('users.status', UserStatus::Active)
            ->where('roles.slug', RoleType::Buyer->value)
            ->select('users.*')
            ->first();

        if ($buyer === null) {
            throw new RecipientUnavailableException();
        }

        $assetId = null;

        if ($data->assetId !== null) {
            /** @var Asset|null $asset */
            $asset = Asset::query()
                ->whereKey($data->assetId)
                ->where('seller_id', $seller->id)
                ->first();

            if ($asset === null) {
                throw new AssetNotFoundException();
            }

            $assetId = $asset->id;
        }

        return $this->model->newQuery()->create([
            'sender_id' => $seller->id,
            'receiver_id' => $buyer->id,
            'asset_id' => $assetId,
            'content' => $data->content,
        ])->load([
            'sender:id,name',
            'sender.sellerProfile:id,user_id,company_name',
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

    private function sellerParticipatesInConversation(User $seller, int $buyerId, ?int $assetId): bool
    {
        return $this->sellerThreadQuery($seller, $buyerId, $assetId)->exists();
    }

    /**
     * @return Builder<Message>
     */
    private function sellerParticipantQuery(User $seller): Builder
    {
        return $this->model->newQuery()
            ->where(function (Builder $query) use ($seller): void {
                $query
                    ->where('sender_id', $seller->id)
                    ->orWhere('receiver_id', $seller->id);
            });
    }

    /**
     * @return Builder<Message>
     */
    private function sellerThreadQuery(User $seller, int $buyerId, ?int $assetId): Builder
    {
        $query = $this->model->newQuery()
            ->where(function (Builder $query) use ($seller, $buyerId): void {
                $query
                    ->where(function (Builder $inner) use ($seller, $buyerId): void {
                        $inner
                            ->where('sender_id', $seller->id)
                            ->where('receiver_id', $buyerId);
                    })
                    ->orWhere(function (Builder $inner) use ($seller, $buyerId): void {
                        $inner
                            ->where('sender_id', $buyerId)
                            ->where('receiver_id', $seller->id);
                    });
            });

        if ($assetId === null) {
            $query->whereNull('asset_id');
        } else {
            $query->where('asset_id', $assetId);
        }

        return $query;
    }

    private function sellerCounterparty(User $seller, Message $message): User
    {
        if ($message->sender_id === $seller->id) {
            return $message->receiver;
        }

        return $message->sender;
    }

    private function resolveAssetIdFromRouteKey(int $assetRouteKey): ?int
    {
        return $assetRouteKey === 0 ? null : $assetRouteKey;
    }
}
