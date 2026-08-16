<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Seller;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SellerAssetListResource extends JsonResource
{
    /**
     * @param array{
     *     categories: list<array{id: int, name: string}>,
     *     license_types: list<array{id: int, name: string}>,
     *     statuses: list<array{id: int, name: string}>,
     *     currencies: list<array{id: int, code: string, symbol: string}>,
     *     countries: list<array{code: string, label: string}>,
     *     features: list<array{id: int, name: string}>
     * } $formOptions
     */
    public function __construct(
        LengthAwarePaginator $resource,
        private readonly array $formOptions,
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
            'assets' => SellerAssetResource::collection($paginator->items())->resolve(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'form_options' => $this->formOptions,
        ];
    }
}
