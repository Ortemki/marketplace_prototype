<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Messages;

use App\Exceptions\Domain\ApiDomainException;
use Symfony\Component\HttpFoundation\Response;

class RecipientUnavailableException extends ApiDomainException
{
    public function __construct()
    {
        parent::__construct(
            status: Response::HTTP_UNPROCESSABLE_ENTITY,
            messageKey: 'errors.messages.recipient_unavailable',
        );
    }
}
