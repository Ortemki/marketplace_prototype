<?php
declare(strict_types=1);

namespace App\Exceptions\Domain\Assets;

use App\Exceptions\Domain\ApiDomainException;
use Symfony\Component\HttpFoundation\Response;

class AssetAlreadyPurchasedException extends ApiDomainException
{
    public function __construct()
    {
        parent::__construct(
            status: Response::HTTP_UNPROCESSABLE_ENTITY,
            messageKey: 'errors.buyer.asset_already_purchased',
        );
    }
}
