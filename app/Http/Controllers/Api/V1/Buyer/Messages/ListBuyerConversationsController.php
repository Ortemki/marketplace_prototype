<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Messages;

use App\Eloquent\Messages\MessageEloquent;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Buyer\BuyerConversationResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ListBuyerConversationsController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly MessageEloquent $messageEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     */
    public function __invoke(): AnonymousResourceCollection
    {
        return BuyerConversationResource::collection(
            $this->messageEloquent->conversationsForBuyer($this->authService->currentUser()),
        );
    }
}
