<?php
declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\Auth\LoginDTO;
use App\DTOs\Auth\RegisterDTO;
use App\Eloquent\Roles\RoleEloquent;
use App\Eloquent\Users\BuyerProfileEloquent;
use App\Eloquent\Users\SellerProfileEloquent;
use App\Eloquent\Users\UserEloquent;
use App\Enums\Roles\RoleType;
use App\Enums\Users\UserStatus;
use App\Exceptions\Domain\Roles\RoleNotFoundException;
use App\Exceptions\Domain\Users\AccountSuspendedException;
use App\Models\Users\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly UserEloquent $userEloquent,
        private readonly RoleEloquent $roleEloquent,
        private readonly BuyerProfileEloquent $buyerProfileEloquent,
        private readonly SellerProfileEloquent $sellerProfileEloquent,
    ) {}

    /**
     * @throws RoleNotFoundException
     * @throws ValidationException
     */
    public function register(RegisterDTO $data): User
    {
        $user = DB::transaction(function () use ($data): User {
            $role = $this->roleEloquent->findBySlugOrFail($data->roleType);

            $user = $this->userEloquent->create(
                roleId: $role->id,
                name: $data->name,
                email: $data->email,
                password: $data->password,
                status: UserStatus::Active,
            );

            match ($data->roleType) {
                RoleType::Buyer => $this->buyerProfileEloquent->createForUser($user),
                RoleType::Seller => $this->sellerProfileEloquent->createForUser($user),
                RoleType::Manager => throw ValidationException::withMessages([
                    'role_slug' => __('validation.enum'),
                ]),
            };

            return $user;
        });

        Auth::login($user);
        session()->regenerate();

        return $this->userEloquent->loadAuthRelations($user);
    }

    /**
     * @throws AccountSuspendedException
     * @throws AuthenticationException
     * @throws ValidationException
     */
    public function login(LoginDTO $data): User
    {
        if (! Auth::attempt([
            'email' => $data->email,
            'password' => $data->password,
        ], $data->remember)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            throw new AuthenticationException();
        }

        if ($user->status !== UserStatus::Active) {
            Auth::logout();
            session()->regenerate();

            throw new AccountSuspendedException();
        }

        session()->regenerate();

        return $this->userEloquent->loadAuthRelations($user);
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
    }

    /**
     * @throws AuthenticationException
     */
    public function currentUser(): User
    {
        return $this->authenticatedUser();
    }

    /**
     * @throws AuthenticationException
     */
    private function authenticatedUser(): User
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            throw new AuthenticationException();
        }

        return $this->userEloquent->loadAuthRelations($user);
    }
}
