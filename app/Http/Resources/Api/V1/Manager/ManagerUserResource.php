<?php
declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Manager;

use App\Models\Users\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class ManagerUserResource extends JsonResource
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
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'role' => [
                'slug' => $this->role->slug->value,
                'label' => $this->role->slug->label(),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
