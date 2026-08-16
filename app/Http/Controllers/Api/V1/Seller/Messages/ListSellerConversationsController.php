<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Messages;

use App\Eloquent\Messages\MessageEloquent;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Seller\SellerConversationResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ListSellerConversationsController extends Controller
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
        return SellerConversationResource::collection(
            $this->messageEloquent->conversationsForSeller($this->authService->currentUser()),
        );
    }
}
