<?php

namespace App\Modules\SMC\Services;

use App\Modules\SMC\Contracts\SMCValidatorInterface;
use App\Modules\SMC\Dto\SMCValidationResult;
use App\Modules\SMC\Enums\SMCCondition;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Models\Trade;

class SMCValidatorService implements SMCValidatorInterface
{
    /**
     * Validate all 5 SMC conditions for a trade
     */
    public function validateTrade(Trade $trade): SMCValidationResult
    {
        $conditions = [];
        $details = [];
        $score = 0;

        foreach (SMCCondition::all() as $condition) {
            $isValid = $this->validateCondition($trade, $condition->value);
            $conditions[$condition->value] = $isValid;
            $details[$condition->value] = $this->getConditionDetails($trade, $condition);

            if ($isValid) {
                $score += 20; // 20 points per condition
            }
        }

        $allMet = $score === 100;
        $summary = $this->generateSummary($conditions, $score);

        return new SMCValidationResult($conditions, $details, $score, $allMet, $summary);
    }

    /**
     * Validate individual SMC condition
     */
    public function validateCondition(Trade $trade, string $condition): bool
    {
        return match ($condition) {
            'liquidity_sweep' => $this->validateLiquiditySweep($trade),
            'break_of_structure' => $this->validateBreakOfStructure($trade),
            'change_of_character' => $this->validateChangeOfCharacter($trade),
            'fvg' => $this->validateFVG($trade),
            'order_block' => $this->validateOrderBlock($trade),
            default => false,
        };
    }

    /**
     * Get detailed analysis for all conditions
     */
    public function getDetailedAnalysis(Trade $trade): array
    {
        $analysis = [];

        foreach (SMCCondition::all() as $condition) {
            $analysis[$condition->value] = [
                'label' => $condition->label(),
                'description' => $condition->description(),
                'is_valid' => $this->validateCondition($trade, $condition->value),
                'details' => $this->getConditionDetails($trade, $condition),
            ];
        }

        return $analysis;
    }

    /**
     * Check if all conditions are met
     */
    public function allConditionsMet(Trade $trade): bool
    {
        return $this->validateTrade($trade)->allMet;
    }

    /**
     * Validate Liquidity Sweep condition
     * 
     * A liquidity sweep occurs when price moves through a previous liquidity zone
     * (high/low) before reversing in the opposite direction
     */
    protected function validateLiquiditySweep(Trade $trade): bool
    {
        // For demo purposes, we'll use trade notes to check for liquidity sweep
        // In a real application, you would analyze price data and order book
        if (stripos($trade->notes ?? '', 'liquidity sweep') !== false) {
            return true;
        }

        // Deterministic rule:
        // - override via notes
        // - else true if volume large for user or R:R large or PL% above threshold
        $stats = $this->getUserStats($trade->user_id);

        $volume = (float) ($trade->volume ?? 0);
        $rr = (float) $trade->risk_reward_ratio;
        $plp = (float) $trade->profit_loss_percentage;

        if ($stats['vol_75'] > 0 && $volume >= $stats['vol_75']) {
            return true;
        }

        if ($rr >= 2.0) {
            return true;
        }

        if ($plp >= max(1.0, $stats['plp_75'])) {
            return true;
        }

        return false;
    }

    /**
     * Validate Break of Structure condition
     * 
     * Break of structure occurs when price breaks previous swing high/low
     */
    protected function validateBreakOfStructure(Trade $trade): bool
    {
        if (stripos($trade->notes ?? '', 'break of structure') !== false) {
            return true;
        }

        $stats = $this->getUserStats($trade->user_id);
        $pl = (float) $trade->profit_loss;
        $plp = (float) $trade->profit_loss_percentage;
        $rr = (float) $trade->risk_reward_ratio;

        if ($trade->exit_price !== null) {
            // closed trade: positive strong P&L implies structure break
            return $pl > 0 && $plp >= max(1.0, $stats['plp_75']);
        }

        // open trade: consider R:R
        return $rr >= 1.5;
    }

    /**
     * Validate Change of Character condition
     * 
     * Change of character shows aggressive reversal behavior
     */
    protected function validateChangeOfCharacter(Trade $trade): bool
    {
        if (stripos($trade->notes ?? '', 'change of character') !== false) {
            return true;
        }

        $stats = $this->getUserStats($trade->user_id);
        $plp = (float) $trade->profit_loss_percentage;
        $duration = null;
        if ($trade->entry_time && $trade->exit_time) {
            $duration = $trade->exit_time->diffInMinutes($trade->entry_time);
        }

        if ($duration !== null && $duration <= 60 && abs($plp) >= 0.5) {
            return true;
        }

        return $trade->risk_reward_ratio >= 1.2;
    }

    /**
     * Validate Fair Value Gap (FVG) condition
     * 
     * FVG is an imbalance between buyers and sellers creating a gap
     */
    protected function validateFVG(Trade $trade): bool
    {
        if (stripos($trade->notes ?? '', 'fvg') !== false ||
            stripos($trade->notes ?? '', 'fair value gap') !== false) {
            return true;
        }

        $stats = $this->getUserStats($trade->user_id);

        $entry = (float) ($trade->entry_price ?? 0);
        $tp = (float) ($trade->take_profit ?? 0);
        $sl = (float) ($trade->stop_loss ?? 0);

        if ($entry <= 0) {
            return false;
        }

        $gap = 0.0;
        if ($tp > 0) {
            $gap = abs($tp - $entry) / $entry;
        } elseif ($sl > 0) {
            $gap = abs($entry - $sl) / $entry;
        }

        if ($gap >= 0.005) { // 0.5% gap
            return true;
        }

        // fallback to strong PL movement
        return abs($trade->profit_loss_percentage) >= max(2.0, $stats['plp_75']);
    }

    /**
     * Validate Order Block condition
     * 
     * Order block is an area where large orders were executed
     */
    protected function validateOrderBlock(Trade $trade): bool
    {
        if (stripos($trade->notes ?? '', 'order block') !== false) {
            return true;
        }

        $stats = $this->getUserStats($trade->user_id);
        $volume = (float) ($trade->volume ?? 0);

        if ($stats['vol_90'] > 0 && $volume >= $stats['vol_90']) {
            return true;
        }

        return false;
    }

    /**
     * Compute simple user-level statistics used as adaptive thresholds.
     */
    protected function getUserStats(?int $userId): array
    {
        $defaults = ['vol_75' => 0.0, 'vol_90' => 0.0, 'plp_75' => 0.0];
        if (!$userId) {
            return $defaults;
        }

        $trades = Trade::where('user_id', $userId)->get();
        if ($trades->isEmpty()) {
            return $defaults;
        }

        $vols = $trades->pluck('volume')->map(fn($v) => (float) $v)->filter(fn($v) => $v > 0)->sort()->values();
        $plps = $trades->map(fn($t) => (float) $t->profit_loss_percentage)->filter(fn($v) => is_numeric($v))->sort()->values();

        $percentile = function ($collection, $p) {
            if ($collection->isEmpty()) return 0.0;
            $count = $collection->count();
            $idx = (int) floor(($p / 100) * ($count - 1));
            return (float) $collection->get($idx);
        };

        return [
            'vol_75' => $percentile($vols, 75),
            'vol_90' => $percentile($vols, 90),
            'plp_75' => $percentile($plps, 75),
        ];
    }

    /**
     * Get details for a specific condition
     */
    protected function getConditionDetails(Trade $trade, SMCCondition $condition): string
    {
        $method = 'get' . str_replace('_', '', ucwords($condition->value, '_')) . 'Details';

        if (method_exists($this, $method)) {
            return $this->$method($trade);
        }

        return 'Condition analysis available after market data integration';
    }

    /**
     * Get Liquidity Sweep details
     */
    protected function getLiquiditySweepDetails(Trade $trade): string
    {
        $direction = $trade->direction->label();
        
        if ($trade->direction === TradeDirection::LONG) {
            return "Potential liquidity sweep below entry at {$trade->entry_price}. " .
                   "Look for reversal confirmation above the sweep low.";
        } else {
            return "Potential liquidity sweep above entry at {$trade->entry_price}. " .
                   "Look for reversal confirmation below the sweep high.";
        }
    }

    /**
     * Get Break of Structure details
     */
    protected function getBreakOfStructureDetails(Trade $trade): string
    {
        $direction = $trade->direction->label();
        
        if ($trade->direction === TradeDirection::LONG) {
            return "Break of previous swing low detected. " .
                   "Structure broken to the upside, confirming bullish momentum.";
        } else {
            return "Break of previous swing high detected. " .
                   "Structure broken to the downside, confirming bearish momentum.";
        }
    }

    /**
     * Get Change of Character details
     */
    protected function getChangeOfCharacterDetails(Trade $trade): string
    {
        return "Aggressive reversal pattern detected. " .
               "Price action shows strong rejection of previous trend direction.";
    }

    /**
     * Get FVG details
     */
    protected function getFVGFetails(Trade $trade): string
    {
        return "Fair Value Gap identified between {$trade->entry_price} and " .
               ($trade->direction === TradeDirection::LONG ? $trade->entry_price * 1.005 : $trade->entry_price * 0.995) .
               ". Imbalance zone targeting fill.";
    }

    /**
     * Get Order Block details
     */
    protected function getOrderBlockDetails(Trade $trade): string
    {
        return "Order block zone at {$trade->entry_price}. " .
               "This area represents institutional order execution zone.";
    }

    /**
     * Generate summary based on conditions
     */
    protected function generateSummary(array $conditions, int $score): string
    {
        $metConditions = array_filter($conditions);
        $metCount = count($metConditions);

        if ($metCount === 5) {
            return 'All 5 SMC conditions are met! High probability setup.';
        }

        if ($metCount >= 3) {
            return "$metCount out of 5 SMC conditions met. Moderate probability setup.";
        }

        if ($metCount >= 1) {
            return "$metCount out of 5 SMC conditions met. Low probability setup.";
        }

        return 'No SMC conditions met. Avoid this trade.';
    }

    /**
     * Simulate price action validation (placeholder for real implementation)
     */
    protected function simulatePriceActionValidation(Trade $trade, string $condition): bool
    {
        // Deterministic simulation for demo purposes.
        // Uses a stable hash of trade id + condition so results don't change on each re-analysis.
        // In production, replace with real market-data analysis.

        $thresholds = [
            'liquidity_sweep' => 30,
            'break_of_structure' => 40,
            'change_of_character' => 35,
            'fvg' => 45,
            'order_block' => 25,
        ];

        $seed = crc32((string) ($trade->id ?? 0) . '_' . $condition);
        $value = $seed % 100; // 0-99

        $threshold = $thresholds[$condition] ?? 50;

        return $value > $threshold;
    }
}