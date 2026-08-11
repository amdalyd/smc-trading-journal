<?php

namespace App\Modules\Trading\Requests;

use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->trade);
    }

    public function rules(): array
    {
        return [
            'symbol' => ['sometimes', 'string', 'max:20'],
            'asset_type' => ['sometimes', Rule::enum(AssetType::class)],
            'direction' => ['sometimes', Rule::enum(TradeDirection::class)],
            'entry_price' => ['sometimes', 'numeric', 'min:0'],
            'volume' => ['sometimes', 'numeric', 'min:0'],
            'leverage' => ['nullable', 'integer', 'min:1', 'max:100'],
            'stop_loss' => ['nullable', 'numeric', 'min:0'],
            'take_profit' => ['nullable', 'numeric', 'min:0'],
            'entry_time' => ['sometimes', 'date'],
            'exit_time' => ['nullable', 'date', 'after_or_equal:entry_time'],
            'exit_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['sometimes', Rule::enum(TradeStatus::class)],
            'notes' => ['nullable', 'string', 'max:5000'],
            'broker' => ['nullable', 'string', 'max:100'],
            'timeframe' => ['nullable', 'string', 'max:20'],
            'strategy' => ['nullable', 'string', 'max:100'],
        ];
    }
}