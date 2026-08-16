<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Messages;

use App\Eloquent\Messages\MessageEloquent;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Exceptions\Domain\Messages\RecipientUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Seller\SendSellerMessageRequest;
use App\Http\Resources\Api\V1\Seller\SellerChatMessageResource;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class SendSellerMessageController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly MessageEloquent $messageEloquent,
    ) {}

    /**
     * @throws AuthenticationException
     * @throws ValidationException
     * @throws RecipientUnavailableException
     * @throws AssetNotFoundException
     */
    public function __invoke(SendSellerMessageRequest $request): JsonResponse
    {
        $message = $this->messageEloquent->sendFromSeller(
            seller: $this->authService->currentUser(),
            data: $request->getSendSellerMessageDTO(),
        );

        return (new SellerChatMessageResource($message))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
