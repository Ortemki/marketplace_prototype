<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Seller\Buyers;

use App\Eloquent\Users\BuyerProfileEloquent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Seller\ListSellerBuyersRequest;
use App\Http\Resources\Api\V1\Seller\SellerBuyerListResource;
use Illuminate\Validation\ValidationException;

class ListSellerBuyersController extends Controller
{
    public function __construct(
        private readonly BuyerProfileEloquent $buyerProfileEloquent,
    ) {}

    /**
     * @throws ValidationException
     */
    public function __invoke(ListSellerBuyersRequest $request): SellerBuyerListResource
    {
        return new SellerBuyerListResource(
            resource: $this->buyerProfileEloquent->paginateForSeller($request->getListSellerBuyersDTO()),
            filterOptions: $this->buyerProfileEloquent->filterOptionsForSeller(),
        );
    }
}
