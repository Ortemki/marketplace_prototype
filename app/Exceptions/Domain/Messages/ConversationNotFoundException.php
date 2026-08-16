<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Messages;

use App\Exceptions\Domain\EntityNotFoundException;

class ConversationNotFoundException extends EntityNotFoundException
{
    public function __construct()
    {
        parent::__construct('errors.entities.conversation_not_found');
    }
}
