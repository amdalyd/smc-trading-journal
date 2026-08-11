<?php

namespace App\Modules\SMC\Contracts;

use App\Modules\Trading\Models\Trade;
use App\Modules\SMC\Dto\SMCValidationResult;

interface SMCValidatorInterface
{
    /**
     * Validate all 5 SMC conditions for a trade
     */
    public function validateTrade(Trade $trade): SMCValidationResult;

    /**
     * Validate individual SMC condition
     */
    public function validateCondition(Trade $trade, string $condition): bool;

    /**
     * Get detailed analysis for all conditions
     */
    public function getDetailedAnalysis(Trade $trade): array;

    /**
     * Check if all conditions are met
     */
    public function allConditionsMet(Trade $trade): bool;
}