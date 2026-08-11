<?php

namespace App\Modules\Trading\Models;

use App\Modules\SMC\Models\SMCAnalysis;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Enums\AssetType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Trade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'symbol',
        'asset_type',
        'direction',
        'entry_price',
        'exit_price',
        'stop_loss',
        'take_profit',
        'volume',
        'leverage',
        'entry_time',
        'exit_time',
        'status',
        'notes',
        'broker',
        'timeframe',
        'strategy',
    ];

    protected $casts = [
        'entry_price' => 'decimal:8',
        'exit_price' => 'decimal:8',
        'stop_loss' => 'decimal:8',
        'take_profit' => 'decimal:8',
        'volume' => 'decimal:8',
        'leverage' => 'integer',
        'entry_time' => 'datetime',
        'exit_time' => 'datetime',
        'direction' => TradeDirection::class,
        'status' => TradeStatus::class,
        'asset_type' => AssetType::class,
    ];

    protected $appends = [
        'profit_loss',
        'profit_loss_percentage',
        'risk_reward_ratio',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function smcAnalysis(): HasOne
    {
        return $this->hasOne(SMCAnalysis::class);
    }

    public function tradeImages(): HasMany
    {
        return $this->hasMany(\App\Modules\Trading\Models\TradeImage::class);
    }

    public function getProfitLossAttribute(): float
    {
        if ($this->entry_price === null || $this->exit_price === null || $this->volume === null) {
            return 0.0;
        }

        $multiplier = $this->direction === TradeDirection::LONG ? 1 : -1;
        $priceDifference = ($this->exit_price - $this->entry_price) * $multiplier;

        return $priceDifference * $this->volume;
    }

    public function getProfitLossPercentageAttribute(): float
    {
        if ($this->entry_price === null || $this->volume === null) {
            return 0.0;
        }

        $entryPrice = (float) $this->entry_price;
        $volume = (float) $this->volume;

        if ($entryPrice === 0.0 || $volume === 0.0) {
            return 0.0;
        }

        $denominator = $entryPrice * $volume;

        return $denominator === 0.0 ? 0.0 : (($this->profit_loss / $denominator) * 100);
    }

    public function getRiskRewardRatioAttribute(): float
    {
        if ($this->stop_loss === null || $this->take_profit === null || $this->entry_price === null) {
            return 0.0;
        }

        $risk = abs($this->entry_price - $this->stop_loss);
        $reward = abs($this->take_profit - $this->entry_price);

        return $risk > 0 ? ($reward / $risk) : 0.0;
    }

    public function getIsProfitableAttribute(): bool
    {
        return $this->profit_loss > 0;
    }

    public function scopeProfitable($query)
    {
        return $query->whereRaw('(exit_price - entry_price) * CASE WHEN direction = \'long\' THEN 1 ELSE -1 END > 0');
    }

    public function scopeLosing($query)
    {
        return $query->whereRaw('(exit_price - entry_price) * CASE WHEN direction = \'long\' THEN 1 ELSE -1 END < 0');
    }

    public function scopeByStatus($query, TradeStatus $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByDirection($query, TradeDirection $direction)
    {
        return $query->where('direction', $direction);
    }

    public function scopeByAssetType($query, AssetType $assetType)
    {
        return $query->where('asset_type', $assetType);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('entry_time', '>=', now()->subDays($days));
    }

    public static function boot()
{
    parent::boot();

    static::saving(function ($trade) {
        if ($trade->entry_price !== null && $trade->exit_price !== null) {
            $multiplier = $trade->direction === TradeDirection::LONG ? 1 : -1;
            $trade->profit_loss = (($trade->exit_price - $trade->entry_price) * $multiplier) * $trade->volume;
        }
    });
}






}
