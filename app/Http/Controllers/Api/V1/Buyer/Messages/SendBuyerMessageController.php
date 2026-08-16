<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Buyer\Messages;

use App\Eloquent\Messages\MessageEloquent;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Exceptions\Domain\Messages\RecipientUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Buyer\SendBuyerMessageRequest;
use App\Http\Resources\Api\V1\Buyer\BuyerChatMessageResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class SendBuyerMessageController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly MessageEloquent $messageEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws ValidationException
     * @throws AssetNotFoundException
     * @throws RecipientUnavailableException
     */
    public function __invoke(SendBuyerMessageRequest $request): JsonResponse
    {
        $message = $this->messageEloquent->sendFromBuyer(
            buyer: $this->authService->currentUser(),
            data: $request->getSendBuyerMessageDTO(),
        );

        return (new BuyerChatMessageResource($message))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
