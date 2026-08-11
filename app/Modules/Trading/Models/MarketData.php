<?php

namespace App\Modules\Trading\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketData extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'timeframe',
        'timestamp',
        'open',
        'high',
        'low',
        'close',
        'volume',
        'sma_20',
        'sma_50',
        'rsi_14',
        'macd',
        'atr_14',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'open' => 'decimal:6',
        'high' => 'decimal:6',
        'low' => 'decimal:6',
        'close' => 'decimal:6',
        'volume' => 'decimal:2',
        'sma_20' => 'decimal:6',
        'sma_50' => 'decimal:6',
        'rsi_14' => 'decimal:2',
        'macd' => 'decimal:6',
        'atr_14' => 'decimal:6',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the current price (close)
     */
    public function getCurrentPrice(): float
    {
        return (float) $this->close;
    }

    /**
     * Get daily volatility
     */
    public function getVolatility(): float
    {
        return ((float) $this->high - (float) $this->low) / (float) $this->close * 100;
    }

    /**
     * Scope to latest candle
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('timestamp', 'desc')->limit(1);
    }

    /**
     * Scope by symbol and timeframe
     */
    public function scopeForSymbol($query, string $symbol)
    {
        return $query->where('symbol', $symbol);
    }

    public function scopeForTimeframe($query, string $timeframe)
    {
        return $query->where('timeframe', $timeframe);
    }
}
