<?php
namespace Database\Factories;
use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Models\Trade;
use Illuminate\Database\Eloquent\Factories\Factory;

class TradeFactory extends Factory
{
    protected $model = Trade::class;
    public function definition(): array
    {
        $entryPrice = $this->faker->randomFloat(4, 10, 1000);
        $direction = $this->faker->randomElement([TradeDirection::LONG, TradeDirection::SHORT]);
        $isProfitable = $this->faker->boolean(70);
        $profitFactor = $this->faker->randomFloat(2, 0.5, 5);
        $lossFactor = $this->faker->randomFloat(2, 0.5, 3);
        $exitPrice = $isProfitable
            ? ($direction === TradeDirection::LONG ? $entryPrice * (1 + ($profitFactor / 100)) : $entryPrice * (1 - ($profitFactor / 100)))
            : ($direction === TradeDirection::LONG ? $entryPrice * (1 - ($lossFactor / 100)) : $entryPrice * (1 + ($lossFactor / 100)));
        $status = $this->faker->boolean(80) ? TradeStatus::CLOSED : TradeStatus::OPEN;

        return [
            'user_id' => 1,
            'symbol' => $this->faker->randomElement(['EUR/USD', 'GBP/USD', 'BTC/USD', 'ETH/USD', 'AAPL', 'MSFT']),
            'asset_type' => $this->faker->randomElement(AssetType::values()),
            'direction' => $direction,
            'entry_price' => $entryPrice,
            'exit_price' => $status === TradeStatus::CLOSED ? $exitPrice : null,
            'stop_loss' => $entryPrice * (1 - ($this->faker->randomFloat(1, 0.5, 2) / 100)),
            'take_profit' => $entryPrice * (1 + ($this->faker->randomFloat(1, 1, 3) / 100)),
            'volume' => $this->faker->randomFloat(2, 0.01, 10),
            'leverage' => $this->faker->randomElement([1, 2, 5, 10, 20]),
            'entry_time' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'exit_time' => $status === TradeStatus::CLOSED ? $this->faker->dateTimeBetween('-29 days', 'now') : null,
            'status' => $status,
            'notes' => $this->faker->boolean(30) ? $this->faker->sentence : null,
            'broker' => $this->faker->randomElement(['MetaTrader 5', 'TradingView', 'Binance']),
            'timeframe' => $this->faker->randomElement(['1M', '5M', '15M', '1H', '4H', '1D']),
            'strategy' => $this->faker->randomElement(['SMC Scalping', 'Break of Structure', 'FVG Trade']),
        ];
    }
}