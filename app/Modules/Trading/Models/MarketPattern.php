<?php

namespace App\Modules\Trading\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketPattern extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'timeframe',
        'pattern_name',
        'pattern_start',
        'pattern_end',
        'entry_level',
        'stop_level',
        'target_level',
        'expected_profit',
        'risk_reward_ratio',
        'status',
        'confirmation_at',
        'analysis_notes',
        'conditions',
    ];

    protected $casts = [
        'pattern_start' => 'datetime',
        'pattern_end' => 'datetime',
        'confirmation_at' => 'datetime',
        'entry_level' => 'decimal:6',
        'stop_level' => 'decimal:6',
        'target_level' => 'decimal:6',
        'expected_profit' => 'decimal:6',
        'risk_reward_ratio' => 'decimal:2',
        'conditions' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Get pattern duration in hours
     */
    public function getDurationInHours(): int
    {
        return $this->pattern_end->diffInHours($this->pattern_start);
    }

    /**
     * Calculate profit potential
     */
    public function calculateProfitPotential(float $entryPrice): float
    {
        $profit = ((float) $this->target_level - $entryPrice);
        return $profit;
    }

    /**
     * Scope: only confirmed patterns
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope: active patterns
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['forming', 'confirmed']);
    }

    /**
     * Scope: high probability patterns (high R:R)
     */
    public function scopeHighProbability($query, float $minRR = 2.0)
    {
        return $query->where('risk_reward_ratio', '>=', $minRR);
    }
}
