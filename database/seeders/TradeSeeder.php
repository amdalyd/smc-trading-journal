<?php

namespace Database\Seeders;

use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Models\Trade;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TradeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $user = User::first();

        if (!$user) {
            $this->command->info('No user found, skipping trade seeding');
            return;
        }

        $symbols = [
            'EUR/USD', 'GBP/USD', 'USD/JPY', 'BTC/USD', 'ETH/USD',
            'AAPL', 'MSFT', 'GOOGL', 'TSLA', 'AMZN',
            'Gold', 'Silver', 'Oil', 'SPX', 'NASDAQ'
        ];

        $strategies = [
            'SMC Scalping', 'SMC Swing', 'Liquidity Grab',
            'Break of Structure', 'FVG Trade', 'Order Block Trade'
        ];

        $timeframes = ['1M', '5M', '15M', '1H', '4H', '1D'];

        for ($i = 0; $i < 50; $i++) {
            $entryPrice = $faker->randomFloat(4, 10, 1000);
            $direction = $faker->randomElement([TradeDirection::LONG, TradeDirection::SHORT]);
            $volume = $faker->randomFloat(2, 0.01, 10);

            // Calculate exit price based on direction for profitability
            $profitFactor = $faker->randomFloat(2, 0.5, 5);
            $isProfitable = $faker->boolean(70); // 70% win rate for demo

            if ($isProfitable) {
                $exitPrice = $direction === TradeDirection::LONG 
                    ? $entryPrice * (1 + ($profitFactor / 100)) 
                    : $entryPrice * (1 - ($profitFactor / 100));
            } else {
                $lossFactor = $faker->randomFloat(2, 0.5, 3);
                $exitPrice = $direction === TradeDirection::LONG 
                    ? $entryPrice * (1 - ($lossFactor / 100)) 
                    : $entryPrice * (1 + ($lossFactor / 100));
            }

            $status = $faker->boolean(80) ? TradeStatus::CLOSED : TradeStatus::OPEN;

            Trade::create([
                'user_id' => $user->id,
                'symbol' => $faker->randomElement($symbols),
                'asset_type' => $faker->randomElement(AssetType::values()),
                'direction' => $direction,
                'entry_price' => $entryPrice,
                'exit_price' => $status === TradeStatus::CLOSED ? $exitPrice : null,
                'stop_loss' => $entryPrice * (1 - ($faker->randomFloat(1, 0.5, 2) / 100)),
                'take_profit' => $entryPrice * (1 + ($faker->randomFloat(1, 1, 3) / 100)),
                'volume' => $volume,
                'leverage' => $faker->randomElement([1, 2, 5, 10, 20, 50]),
                'entry_time' => $faker->dateTimeBetween('-30 days', 'now'),
                'exit_time' => $status === TradeStatus::CLOSED 
                    ? $faker->dateTimeBetween('-29 days', 'now') 
                    : null,
                'status' => $status,
                'notes' => $faker->boolean(30) ? $faker->sentence : null,
                'broker' => $faker->randomElement(['MetaTrader 5', 'TradingView', 'Binance', 'Bybit']),
                'timeframe' => $faker->randomElement($timeframes),
                'strategy' => $faker->randomElement($strategies),
            ]);
        }
    }
}