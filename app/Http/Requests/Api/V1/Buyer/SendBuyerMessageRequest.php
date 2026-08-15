<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Buyer;

use App\DTOs\Buyer\SendBuyerMessageDTO;
use Illuminate\Foundation\Http\FormRequest;

class SendBuyerMessageRequest extends FormRequest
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
            'asset_slug' => ['required', 'string', 'exists:assets,slug'],
            'content' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'asset_slug' => __('ui/marketplace.contact.asset'),
            'content' => __('ui/marketplace.contact.message'),
        ];
    }

    public function getSendBuyerMessageDTO(): SendBuyerMessageDTO
    {
        return new SendBuyerMessageDTO(
            assetSlug: $this->validated('asset_slug'),
            content: trim($this->validated('content')),
        );
    }
}
