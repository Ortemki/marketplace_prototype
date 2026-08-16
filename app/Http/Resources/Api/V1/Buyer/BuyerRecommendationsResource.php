<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Buyer;

use App\Models\Dictionaries\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class BuyerRecommendationsResource extends JsonResource
{
    /**
     * @param EloquentCollection<int, Category> $categories
     * @param EloquentCollection<int, \App\Models\Assets\Asset>|LengthAwarePaginator|Collection<int, \App\Models\Assets\Asset> $assets
     * @param array<string, int>|null $pagination
     */
    public function __construct(
        private readonly bool $configured,
        private readonly Collection|EloquentCollection $categories,
        private readonly Collection|EloquentCollection|LengthAwarePaginator $assets,
        private readonly ?array $pagination = null,
    ) {
        parent::__construct(null);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $assets = $this->assets instanceof LengthAwarePaginator
            ? $this->assets->items()
            : $this->assets->all();

        return [
            'configured' => $this->configured,
            'categories' => $this->categories->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values()->all(),
            'assets' => AssetResource::collection($assets)->resolve(),
            'pagination' => $this->pagination,
        ];
    }
}
