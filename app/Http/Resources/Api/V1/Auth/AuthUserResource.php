<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Auth;

use App\Models\Users\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class AuthUserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role_slug' => $this->role->slug->value,
            'home_url' => route($this->role->slug->value.'.home', [], false),
            'permissions' => $this->role->permissions->pluck('slug')->values()->all(),
        ];
    }
}
