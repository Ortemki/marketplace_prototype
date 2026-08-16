<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Seller;

use Illuminate\Foundation\Http\FormRequest;

class ListSellerConversationMessagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'before_id' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function limit(): int
    {
        return (int) ($this->validated('limit') ?? 50);
    }

    public function beforeId(): ?int
    {
        $beforeId = $this->validated('before_id');

        return $beforeId === null ? null : (int) $beforeId;
    }
}
