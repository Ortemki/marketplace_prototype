<?php
declare(strict_types=1);

namespace App\Exceptions\Domain;

use RuntimeException;
use Throwable;

abstract class ApiDomainException extends RuntimeException
{
    /**
     * @param array<string, scalar> $messageReplacements
     */
    public function __construct(
        private readonly int $status,
        private readonly string $messageKey,
        private readonly array $messageReplacements = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($messageKey, previous: $previous);
    }

    public function status(): int
    {
        return $this->status;
    }

    public function localizedMessage(): string
    {
        return __($this->messageKey, $this->messageReplacements);
    }
}
