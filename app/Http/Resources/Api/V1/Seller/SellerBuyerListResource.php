<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellerBuyerListResource extends JsonResource
{
    /**
     * @param array{
     *     categories: list<array{id: int, name: string, count: int}>
     * } $filterOptions
     */
    public function __construct(
        LengthAwarePaginator $resource,
        private readonly array $filterOptions,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var LengthAwarePaginator $paginator */
        $paginator = $this->resource;

        return [
            'buyers' => SellerBuyerDirectoryResource::collection($paginator->items())->resolve(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'filter_options' => $this->filterOptions,
        ];
    }
}
