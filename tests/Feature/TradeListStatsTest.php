<?php

use App\Livewire\TradeList;
use App\Models\User;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Models\Trade;

it('calculates trade stats without relying on a missing profit_loss column', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Trade::create([
        'user_id' => $user->id,
        'symbol' => 'EUR/USD',
        'asset_type' => 'forex',
        'status' => TradeStatus::CLOSED,
        'direction' => TradeDirection::LONG,
        'entry_price' => 100,
        'exit_price' => 120,
        'volume' => 2,
        'entry_time' => now(),
        'exit_time' => now(),
    ]);

    $stats = (new TradeList())->getStats();

    expect($stats['total_trades'])->toBe(1)
        ->and($stats['profitable_trades'])->toBe(1)
        ->and($stats['total_profit'])->toBe(40.0)
        ->and($stats['win_rate'])->toBe(100);
});
