<?php
declare(strict_types=1);

namespace App\Eloquent\Users;

use App\DTOs\Seller\UpdateSellerProfileDTO;
use App\Exceptions\Domain\Users\SellerProfileNotFoundException;
use App\Models\Users\SellerProfile;
use App\Models\Users\User;

class SellerProfileEloquent
{
    public function __construct(
        private readonly SellerProfile $model,
    ) {}

    public function createForUser(User $user, string $companyName = ''): SellerProfile
    {
        return $this->model->newQuery()->create([
            'user_id' => $user->id,
            'company_name' => $companyName,
        ]);
    }

    /**
     * @throws SellerProfileNotFoundException
     */
    public function findForUserOrFail(User $user): SellerProfile
    {
        $profile = $this->model->newQuery()
            ->where('user_id', $user->id)
            ->first();

        if (! $profile instanceof SellerProfile) {
            throw new SellerProfileNotFoundException();
        }

        return $profile;
    }

    /**
     * @throws SellerProfileNotFoundException
     */
    public function updateFromDto(User $user, UpdateSellerProfileDTO $data): SellerProfile
    {
        $profile = $this->model->newQuery()
            ->where('user_id', $user->id)
            ->first();

        if (! $profile instanceof SellerProfile) {
            throw new SellerProfileNotFoundException();
        }

        $profile->update([
            'company_name' => $data->companyName,
            'description' => $data->description,
        ]);

        return $profile->fresh();
    }
}
