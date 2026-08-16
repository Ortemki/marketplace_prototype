<?php
declare(strict_types=1);

namespace App\Eloquent\Assets;

use App\DTOs\Buyer\ListBuyerAssetsDTO;
use App\DTOs\Manager\ListManagerAssetsDTO;
use App\DTOs\Manager\UpdateAssetVisibilityDTO;
use App\DTOs\Seller\StoreAssetDTO;
use App\Enums\Assets\CountryCode;
use App\Exceptions\Domain\Assets\AssetNotFoundException;
use App\Models\Assets\Asset;
use App\Models\Dictionaries\AssetStatus;
use App\Models\Dictionaries\Category;
use App\Models\Dictionaries\Currency;
use App\Models\Dictionaries\Feature;
use App\Models\Dictionaries\LicenseType;
use App\Models\Users\User;
use App\Support\Assets\AssetSlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
class AssetEloquent
{
    public function __construct(
        private readonly Asset $model,
    ) {}

    public function paginateForBuyer(ListBuyerAssetsDTO $filters): LengthAwarePaginator
    {
        $query = $this->visibleAssetsQuery();

        if ($filters->search !== null && $filters->search !== '') {
            $term = '%'.$filters->search.'%';

            $query->where(function (Builder $builder) use ($term): void {
                $builder
                    ->where('title', 'like', $term)
                    ->orWhere('slug', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('regulatory_body', 'like', $term);
            });
        }

        if ($filters->countryCode instanceof CountryCode) {
            $query->where('country_code', $filters->countryCode->value);
        }

        if ($filters->categoryId !== null) {
            $query->where('category_id', $filters->categoryId);
        }

        if ($filters->assetStatusId !== null) {
            $query->where('asset_status_id', $filters->assetStatusId);
        }

        if ($filters->currencyId !== null) {
            $query->where('currency_id', $filters->currencyId);
        }

        if ($filters->minPriceCents !== null) {
            $query->where('asking_price_cents', '>=', $filters->minPriceCents);
        }

        if ($filters->maxPriceCents !== null) {
            $query->where('asking_price_cents', '<=', $filters->maxPriceCents);
        }

        return $query
            ->orderByDesc('is_validated')
            ->orderByDesc('created_at')
            ->paginate(
                perPage: $filters->perPage,
                page: $filters->page,
            );
    }

    /**
     * @param list<int> $categoryIds
     */
    public function paginateForBuyerByCategoryIds(array $categoryIds, int $page, int $perPage): LengthAwarePaginator
    {
        return $this->visibleAssetsQuery()
            ->whereIn('category_id', $categoryIds)
            ->orderByDesc('is_validated')
            ->orderByDesc('created_at')
            ->paginate(
                perPage: $perPage,
                page: $page,
            );
    }

    /**
     * @param list<int> $categoryIds
     */
    public function countForBuyerByCategoryIds(array $categoryIds): int
    {
        return $this->visibleAssetsQuery()
            ->whereIn('category_id', $categoryIds)
            ->count();
    }

    /**
     * @param list<int> $categoryIds
     * @return Collection<int, Asset>
     */
    public function previewForBuyerByCategoryIds(array $categoryIds, int $limit): Collection
    {
        return $this->visibleAssetsQuery()
            ->whereIn('category_id', $categoryIds)
            ->orderByDesc('is_validated')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * @return array{
     *     categories: list<array{id: int, name: string}>,
     *     countries: list<array{code: string, label: string}>,
     *     statuses: list<array{id: int, name: string}>,
     *     currencies: list<array{id: int, code: string, symbol: string}>
     * }
     */
    public function filterOptions(): array
    {
        return [
            'total_assets' => Asset::query()->where('is_visible', true)->count(),
            'categories' => Category::query()
                ->withCount([
                    'assets as assets_count' => fn ($query) => $query->where('is_visible', true),
                ])
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'count' => (int) $category->assets_count,
                ])
                ->values()
                ->all(),
            'countries' => collect(CountryCode::cases())
                ->map(fn (CountryCode $country): array => [
                    'code' => $country->value,
                    'label' => $country->label(),
                ])
                ->values()
                ->all(),
            'statuses' => AssetStatus::query()
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (AssetStatus $status): array => [
                    'id' => $status->id,
                    'name' => $status->name,
                ])
                ->values()
                ->all(),
            'currencies' => Currency::query()
                ->orderBy('code')
                ->get(['id', 'code', 'symbol'])
                ->map(fn (Currency $currency): array => [
                    'id' => $currency->id,
                    'code' => $currency->code,
                    'symbol' => $currency->symbol,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @throws AssetNotFoundException
     */
    public function findVisibleForBuyerBySlugOrFail(string $slug, bool $trackView = true): Asset
    {
        /** @var Asset|null $asset */
        $asset = $this->visibleAssetsQuery()->where('slug', $slug)->first();

        if ($asset === null) {
            throw new AssetNotFoundException();
        }

        if ($trackView) {
            $asset->increment('views');
            $asset->refresh();
        }

        return $asset;
    }

    public function paginateForSeller(User $seller, int $page, int $perPage): LengthAwarePaginator
    {
        return $this->sellerAssetsQuery($seller)
            ->orderByDesc('created_at')
            ->paginate(
                perPage: $perPage,
                page: $page,
            );
    }

    public function paginateForManager(ListManagerAssetsDTO $filters): LengthAwarePaginator
    {
        $query = $this->managerAssetsQuery();

        if ($filters->search !== null && $filters->search !== '') {
            $term = '%'.$filters->search.'%';

            $query->where(function (Builder $builder) use ($term): void {
                $builder
                    ->where('title', 'like', $term)
                    ->orWhere('slug', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('regulatory_body', 'like', $term);
            });
        }

        if ($filters->categoryId !== null) {
            $query->where('category_id', $filters->categoryId);
        }

        if ($filters->isVisible !== null) {
            $query->where('is_visible', $filters->isVisible);
        }

        return $query
            ->orderByDesc('created_at')
            ->paginate(
                perPage: $filters->perPage,
                page: $filters->page,
            );
    }

    /**
     * @return array{
     *     categories: list<array{id: int, name: string}>
     * }
     */
    public function filterOptionsForManager(): array
    {
        return [
            'categories' => Category::query()
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])
                ->values()
                ->all(),
        ];
    }

    /**
     * @throws AssetNotFoundException
     */
    public function findByIdOrFail(int $id): Asset
    {
        /** @var Asset|null $asset */
        $asset = $this->managerAssetsQuery()->where('id', $id)->first();

        if ($asset === null) {
            throw new AssetNotFoundException();
        }

        return $asset;
    }

    /**
     * @throws AssetNotFoundException
     */
    public function updateVisibility(UpdateAssetVisibilityDTO $data): Asset
    {
        $asset = $this->findByIdOrFail($data->assetId);
        $asset->update(['is_visible' => $data->isVisible]);

        return $this->loadManagerRelations($asset->fresh());
    }

    public function createForSeller(User $seller, StoreAssetDTO $data): Asset
    {
        return DB::transaction(function () use ($seller, $data): Asset {
            /** @var Asset $asset */
            $asset = $this->model->newQuery()->create([
                'seller_id' => $seller->id,
                'title' => $data->title,
                'slug' => AssetSlugGenerator::fromTitle($data->title),
                'country_code' => $data->countryCode,
                'category_id' => $data->categoryId,
                'license_type_id' => $data->licenseTypeId,
                'asset_status_id' => $data->assetStatusId,
                'asking_price_cents' => $data->askingPriceCents,
                'currency_id' => $data->currencyId,
                'employees_min' => $data->employeesMin,
                'employees_max' => $data->employeesMax,
                'year_of_issue' => $data->yearOfIssue,
                'regulatory_body' => $data->regulatoryBody,
                'description' => $data->description,
                'is_validated' => false,
                'is_visible' => true,
                'views' => 0,
            ]);

            $asset->features()->sync($data->featureIds);

            return $this->loadSellerRelations($asset->fresh());
        });
    }

    /**
     * @return array{
     *     categories: list<array{id: int, name: string}>,
     *     license_types: list<array{id: int, name: string}>,
     *     statuses: list<array{id: int, name: string}>,
     *     currencies: list<array{id: int, code: string, symbol: string}>,
     *     countries: list<array{code: string, label: string}>,
     *     features: list<array{id: int, name: string}>
     * }
     */
    public function formOptions(): array
    {
        return Cache::remember('asset.form_options', 3600, function (): array {
            return [
                'categories' => Category::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (Category $category): array => [
                        'id' => $category->id,
                        'name' => $category->name,
                    ])
                    ->values()
                    ->all(),
                'license_types' => LicenseType::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (LicenseType $licenseType): array => [
                        'id' => $licenseType->id,
                        'name' => $licenseType->name,
                    ])
                    ->values()
                    ->all(),
                'statuses' => AssetStatus::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (AssetStatus $status): array => [
                        'id' => $status->id,
                        'name' => $status->name,
                    ])
                    ->values()
                    ->all(),
                'currencies' => Currency::query()
                    ->orderBy('code')
                    ->get(['id', 'code', 'symbol'])
                    ->map(fn (Currency $currency): array => [
                        'id' => $currency->id,
                        'code' => $currency->code,
                        'symbol' => $currency->symbol,
                    ])
                    ->values()
                    ->all(),
                'countries' => collect(CountryCode::cases())
                    ->map(fn (CountryCode $country): array => [
                        'code' => $country->value,
                        'label' => $country->label(),
                    ])
                    ->values()
                    ->all(),
                'features' => Feature::query()
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn (Feature $feature): array => [
                        'id' => $feature->id,
                        'name' => $feature->name,
                    ])
                    ->values()
                    ->all(),
            ];
        });
    }

    /**
     * @return Builder<Asset>
     */
    private function sellerAssetsQuery(User $seller): Builder
    {
        return $this->model->newQuery()
            ->where('seller_id', $seller->id)
            ->with([
                'category',
                'licenseType',
                'assetStatus',
                'currency',
                'features',
            ]);
    }

    private function loadSellerRelations(?Asset $asset): Asset
    {
        if ($asset === null) {
            throw new AssetNotFoundException();
        }

        return $asset->load([
            'category',
            'licenseType',
            'assetStatus',
            'currency',
            'features',
        ]);
    }

    /**
     * @return Builder<Asset>
     */
    private function managerAssetsQuery(): Builder
    {
        return $this->model->newQuery()
            ->with([
                'category',
                'licenseType',
                'assetStatus',
                'currency',
                'features',
                'seller.sellerProfile',
            ]);
    }

    private function loadManagerRelations(?Asset $asset): Asset
    {
        if ($asset === null) {
            throw new AssetNotFoundException();
        }

        return $asset->load([
            'category',
            'licenseType',
            'assetStatus',
            'currency',
            'features',
            'seller.sellerProfile',
        ]);
    }

    /**
     * @return Builder<Asset>
     */
    private function visibleAssetsQuery(): Builder
    {
        return $this->model->newQuery()
            ->where('is_visible', true)
            ->with([
                'category',
                'licenseType',
                'assetStatus',
                'currency',
                'features',
                'seller.sellerProfile',
            ]);
    }
}
