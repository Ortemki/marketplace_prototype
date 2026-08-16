<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Messages;

use App\Eloquent\Messages\MessageEloquent;
use App\Exceptions\Domain\Messages\ConversationNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Buyer\ListBuyerConversationMessagesRequest;
use App\Http\Resources\Api\V1\Buyer\BuyerConversationThreadResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class ListBuyerConversationMessagesController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly MessageEloquent $messageEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws ConversationNotFoundException
     */
    public function __invoke(
        ListBuyerConversationMessagesRequest $request,
        int $seller,
        int $asset,
    ): BuyerConversationThreadResource {
        return new BuyerConversationThreadResource(
            $this->messageEloquent->threadForBuyer(
                buyer: $this->authService->currentUser(),
                sellerId: $seller,
                assetId: $asset,
                beforeId: $request->beforeId(),
                limit: $request->limit(),
            ),
        );
    }
}
