<?php
declare(strict_types=1);

namespace App\Exceptions\Domain;

use Symfony\Component\HttpFoundation\Response;
use Throwable;

abstract class EntityNotFoundException extends ApiDomainException
{
    /**
     * @param array<string, scalar> $messageReplacements
     */
    public function __construct(
        string $messageKey,
        array $messageReplacements = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            status: Response::HTTP_NOT_FOUND,
            messageKey: $messageKey,
            messageReplacements: $messageReplacements,
            previous: $previous,
        );
    }
}
