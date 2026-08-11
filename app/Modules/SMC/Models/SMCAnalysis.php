<?php

namespace App\Modules\SMC\Models;

use App\Modules\Trading\Models\Trade;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SMCAnalysis extends Model
{
    protected $table = 'smc_analyses';
    use HasFactory;

    protected $fillable = [
        'trade_id',
        'has_liquidity_sweep',
        'liquidity_sweep_details',
        'has_break_of_structure',
        'break_of_structure_details',
        'has_change_of_character',
        'change_of_character_details',
        'has_fvg',
        'fvg_details',
        'has_order_block',
        'order_block_details',
        'all_conditions_met',
        'validation_score',
        'analysis_notes',
    ];

    protected $casts = [
        'has_liquidity_sweep' => 'boolean',
        'has_break_of_structure' => 'boolean',
        'has_change_of_character' => 'boolean',
        'has_fvg' => 'boolean',
        'has_order_block' => 'boolean',
        'all_conditions_met' => 'boolean',
        'validation_score' => 'integer',
    ];

    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }

    public function getConditionsMetCountAttribute(): int
    {
        return (
            ($this->has_liquidity_sweep ? 1 : 0) +
            ($this->has_break_of_structure ? 1 : 0) +
            ($this->has_change_of_character ? 1 : 0) +
            ($this->has_fvg ? 1 : 0) +
            ($this->has_order_block ? 1 : 0)
        );
    }

    public function scopeAllConditionsMet($query)
    {
        return $query->where('all_conditions_met', true);
    }

    public function scopeByCondition($query, string $condition, bool $value = true)
    {
        return $query->where("has_$condition", $value);
    }
}