<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Messages;

use App\Eloquent\Messages\MessageEloquent;
use App\Exceptions\Domain\Messages\ConversationNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Seller\ListSellerConversationMessagesRequest;
use App\Http\Resources\Api\V1\Seller\SellerConversationThreadResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;

class ListSellerConversationMessagesController extends Controller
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
        ListSellerConversationMessagesRequest $request,
        int $buyer,
        int $asset,
    ): SellerConversationThreadResource {
        return new SellerConversationThreadResource(
            $this->messageEloquent->threadForSeller(
                seller: $this->authService->currentUser(),
                buyerId: $buyer,
                assetRouteKey: $asset,
                beforeId: $request->beforeId(),
                limit: $request->limit(),
            ),
        );
    }
}
