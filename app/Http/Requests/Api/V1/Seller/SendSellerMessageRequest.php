<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Seller;

use App\DTOs\Seller\SendSellerMessageDTO;
use Illuminate\Foundation\Http\FormRequest;

class SendSellerMessageRequest extends FormRequest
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
            'buyer_id' => ['required', 'integer', 'exists:users,id'],
            'content' => ['required', 'string', 'min:10', 'max:5000'],
            'asset_id' => ['nullable', 'integer', 'exists:assets,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'buyer_id' => __('ui/seller.contact.buyer'),
            'content' => __('ui/seller.contact.message'),
            'asset_id' => __('ui/seller.contact.asset'),
        ];
    }

    public function getSendSellerMessageDTO(): SendSellerMessageDTO
    {
        $assetId = $this->validated('asset_id');

        return new SendSellerMessageDTO(
            buyerId: (int) $this->validated('buyer_id'),
            content: trim((string) $this->validated('content')),
            assetId: $assetId !== null ? (int) $assetId : null,
        );
    }
}
