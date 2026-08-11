<?php

namespace App\Modules\SMC\Services;

use App\Modules\SMC\Contracts\SMCValidatorInterface;
use App\Modules\SMC\Models\SMCAnalysis;
use App\Modules\Trading\Models\Trade;

class AutoSMCAnalysisService
{
    public function __construct(
        private SMCValidatorInterface $validator
    ) {
    }

    /**
     * Automatically analyze a trade for SMC conditions
     */
    public function analyzeTrade(Trade $trade): SMCAnalysis
    {
        $validationResult = $this->validator->validateTrade($trade);

        return SMCAnalysis::updateOrCreate(
            ['trade_id' => $trade->id],
            [
                'has_liquidity_sweep' => $validationResult->conditions['liquidity_sweep'] ?? false,
                'liquidity_sweep_details' => $validationResult->details['liquidity_sweep'] ?? '',
                'has_break_of_structure' => $validationResult->conditions['break_of_structure'] ?? false,
                'break_of_structure_details' => $validationResult->details['break_of_structure'] ?? '',
                'has_change_of_character' => $validationResult->conditions['change_of_character'] ?? false,
                'change_of_character_details' => $validationResult->details['change_of_character'] ?? '',
                'has_fvg' => $validationResult->conditions['fvg'] ?? false,
                'fvg_details' => $validationResult->details['fvg'] ?? '',
                'has_order_block' => $validationResult->conditions['order_block'] ?? false,
                'order_block_details' => $validationResult->details['order_block'] ?? '',
                'all_conditions_met' => $validationResult->allMet,
                'validation_score' => $validationResult->score,
                'analysis_notes' => $validationResult->summary,
                'last_deterministic_analysis_at' => now(),
            ]
        );
    }

    /**
     * Re-analyze all trades
     */
    public function reanalyzeAllTrades(): int
    {
        $analyzedCount = 0;

        Trade::with('smcAnalysis')->chunkById(100, function ($trades) use (&$analyzedCount) {
            foreach ($trades as $trade) {
                $this->analyzeTrade($trade);
                $analyzedCount++;
            }
        });

        return $analyzedCount;
    }

    /**
     * Get detailed analysis for a trade
     */
    public function getDetailedAnalysis(Trade $trade): array
    {
        return $this->validator->getDetailedAnalysis($trade);
    }

    /**
     * Get trades with all SMC conditions met
     */
    // public function getHighProbabilityTrades(int $limit = 10)
    // {
    //     return Trade::whereHas('smcAnalysis', function ($query) {
    //         $query->where('all_conditions_met', true);
    //     })->with('smcAnalysis')->latest()->take($limit)->paginate();
    // }

    public function getHighProbabilityTrades(int $limit = 10)
{
    return Trade::whereHas('smcAnalysis', fn($q) => $q->where('all_conditions_met', true))
        ->with('smcAnalysis')
        ->latest()
        ->paginate($limit);  // ← Retourne un LengthAwarePaginator
}
    /**
     * Get trades by SMC condition
     */
    public function getTradesByCondition(string $condition, bool $value = true, int $limit = 10)
    {
        return Trade::whereHas('smcAnalysis', function ($query) use ($condition, $value) {
            $query->where("has_$condition", $value);
        })->with('smcAnalysis')->latest()->take($limit)->paginate();
    }
}
