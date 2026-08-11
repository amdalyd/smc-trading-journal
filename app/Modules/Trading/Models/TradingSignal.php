<?php

namespace App\Modules\Trading\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradingSignal extends Model
{
    protected $fillable = [
        'user_id',
        'trade_id',
        'symbol',
        'timeframe',
        'direction',
        'signal_type',
        'description',
        'price',
        'occurred_at',
        'conditions_met',
        'confidence_score',
        'status',
        'executed_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'executed_at' => 'datetime',
        'conditions_met' => 'array',
        'price' => 'decimal:6',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }

    /**
     * Mark signal as executed
     */
    public function markAsExecuted(): void
    {
        $this->update([
            'status' => 'executed',
            'executed_at' => now(),
        ]);
    }

    /**
     * Scope: only pending signals
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: high confidence signals
     */
    public function scopeHighConfidence($query, int $minScore = 70)
    {
        return $query->where('confidence_score', '>=', $minScore);
    }

    /**
     * Scope: recent signals
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('occurred_at', '>=', now()->subDays($days));
    }
}
