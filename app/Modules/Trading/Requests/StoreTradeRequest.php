<?php

namespace App\Modules\Trading\Requests;

use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'symbol' => ['required', 'string', 'max:20'],
            'asset_type' => ['required', Rule::enum(AssetType::class)],
            'direction' => ['required', Rule::enum(TradeDirection::class)],
            'entry_price' => ['required', 'numeric', 'min:0'],
            'volume' => ['required', 'numeric', 'min:0'],
            'leverage' => ['nullable', 'integer', 'min:1', 'max:100'],
            'stop_loss' => ['nullable', 'numeric', 'min:0'],
            'take_profit' => ['nullable', 'numeric', 'min:0'],
            'entry_time' => ['required', 'date'],
            'exit_time' => ['nullable', 'date', 'after_or_equal:entry_time'],
            'exit_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(TradeStatus::class)],
            'notes' => ['nullable', 'string', 'max:5000'],
            'broker' => ['nullable', 'string', 'max:100'],
            'timeframe' => ['nullable', 'string', 'max:20'],
            'strategy' => ['nullable', 'string', 'max:100'],
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:10240'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // Set default status if not provided
        if (!isset($validated['status'])) {
            $validated['status'] = TradeStatus::OPEN;
        }

        return $validated;
    }
}