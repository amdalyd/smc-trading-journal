<?php

namespace App\Modules\Analytics\Services;

use App\Modules\SMC\Enums\SMCCondition;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Models\Trade;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AnalyticsService
{
    /**
     * Get dashboard data
     */
    // public function getDashboardData(): array
    // {
    //     $userId = auth()->id();

    //     // Basic stats
    //     $totalTrades = Trade::where('user_id', $userId)->count();
    //     $closedTrades = Trade::where('user_id', $userId)->where('status', TradeStatus::CLOSED)->count();
    //     $openTrades = Trade::where('user_id', $userId)->where('status', TradeStatus::OPEN)->count();

    //     // Profitability
    //     $profitableTrades = Trade::where('user_id', $userId)
    //         ->where('status', TradeStatus::CLOSED)
    //         ->profitable()
    //         ->count();

    //     $losingTrades = Trade::where('user_id', $userId)
    //         ->where('status', TradeStatus::CLOSED)
    //         ->losing()
    //         ->count();

    //     $totalProfit = Trade::where('user_id', $userId)
    //         ->where('status', TradeStatus::CLOSED)
    //         ->sum('profit_loss');

    // //     $totalProfit = Trade::where('user_id', $userId)
    // // ->where('status', TradeStatus::CLOSED)
    // // ->selectRaw('SUM(CASE WHEN direction = \'long\' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as total_profit')
    // // ->value('total_profit') ?? 0;
   

    //     $winRate = $closedTrades > 0 ? ($profitableTrades / $closedTrades) * 100 : 0;

    //     // SMC stats
    //     $tradesWithSMC = Trade::whereHas('smcAnalysis')
    //         ->where('user_id', $userId)
    //         ->count();

    //     $allConditionsMet = Trade::whereHas('smcAnalysis', fn($q) => $q->where('all_conditions_met', true))
    //         ->where('user_id', $userId)
    //         ->count();

    //     // Recent performance (last 30 days)
    //     $recentProfit = Trade::where('user_id', $userId)
    //         ->where('status', TradeStatus::CLOSED)
    //         ->where('exit_time', '>=', now()->subDays(30))
    //         ->sum('profit_loss');

    //     // Best/worst performing assets
    //     $bestAssets = Trade::where('user_id', $userId)
    //         ->where('status', TradeStatus::CLOSED)
    //         ->groupBy('symbol')
    //         ->selectRaw('symbol, SUM(profit_loss) as total_profit, COUNT(*) as trade_count')
    //         ->orderBy('total_profit', 'desc')
    //         ->take(5)
    //         ->get();

    //     $worstAssets = Trade::where('user_id', $userId)
    //         ->where('status', TradeStatus::CLOSED)
    //         ->groupBy('symbol')
    //         ->selectRaw('symbol, SUM(profit_loss) as total_profit, COUNT(*) as trade_count')
    //         ->orderBy('total_profit', 'asc')
    //         ->take(5)
    //         ->get();

    //     // Monthly performance
    //     $monthlyPerformance = $this->getMonthlyPerformance();

    //     // Direction performance
    //     $directionPerformance = $this->getDirectionPerformance();

    //     // Asset type performance
    //     $assetTypePerformance = $this->getAssetTypePerformance();

    //     return [
    //         'total_trades' => $totalTrades,
    //         'closed_trades' => $closedTrades,
    //         'open_trades' => $openTrades,
    //         'profitable_trades' => $profitableTrades,
    //         'losing_trades' => $losingTrades,
    //         'total_profit' => $totalProfit,
    //         'win_rate' => round($winRate, 2),
    //         'recent_profit' => $recentProfit,
    //         'trades_with_smc' => $tradesWithSMC,
    //         'all_conditions_met' => $allConditionsMet,
    //         'best_assets' => $bestAssets,
    //         'worst_assets' => $worstAssets,
    //         'monthly_performance' => $monthlyPerformance,
    //         'direction_performance' => $directionPerformance,
    //         'asset_type_performance' => $assetTypePerformance,
    //     ];
    // }
public function getDashboardData(): array
{
    $userId = auth()->id();

    $totalTrades = Trade::where('user_id', $userId)->count();

    $closedTradesQuery = Trade::where('user_id', $userId)->where('status', TradeStatus::CLOSED);
    $closedTrades = $closedTradesQuery->count();

    $openTrades = Trade::where('user_id', $userId)->where('status', TradeStatus::OPEN)->count();

    // Calcul du profit total avec expression SQL
    $totalProfit = (float) $closedTradesQuery->clone()
        ->selectRaw('SUM(CASE WHEN direction = \'long\' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as total_profit')
        ->value('total_profit') ?? 0;

    $profitableTrades = Trade::where('user_id', $userId)
        ->where('status', TradeStatus::CLOSED)
        ->profitable()
        ->count();

    $losingTrades = Trade::where('user_id', $userId)
        ->where('status', TradeStatus::CLOSED)
        ->losing()
        ->count();

    $winRate = $closedTrades > 0 ? ($profitableTrades / $closedTrades) * 100 : 0;

    // SMC stats
    $tradesWithSMC = Trade::whereHas('smcAnalysis')
        ->where('user_id', $userId)
        ->count();

    $allConditionsMet = Trade::whereHas('smcAnalysis', fn($q) => $q->where('all_conditions_met', true))
        ->where('user_id', $userId)
        ->count();

    $recentProfit = (float) Trade::where('user_id', $userId)
        ->where('status', TradeStatus::CLOSED)
        ->where('exit_time', '>=', now()->subDays(30))
        ->selectRaw('SUM(CASE WHEN direction = \'long\' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as recent_profit')
        ->value('recent_profit') ?? 0;

    $bestAssets = Trade::where('user_id', $userId)
        ->where('status', TradeStatus::CLOSED)
        ->groupBy('symbol')
        ->selectRaw('symbol, SUM(CASE WHEN direction = \'long\' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as total_profit, COUNT(*) as trade_count')
        ->orderBy('total_profit', 'desc')
        ->take(5)
        ->get();

    $worstAssets = Trade::where('user_id', $userId)
        ->where('status', TradeStatus::CLOSED)
        ->groupBy('symbol')
        ->selectRaw('symbol, SUM(CASE WHEN direction = \'long\' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as total_profit, COUNT(*) as trade_count')
        ->orderBy('total_profit', 'asc')
        ->take(5)
        ->get();

    return compact('totalTrades', 'closedTrades', 'openTrades', 'profitableTrades', 'losingTrades', 'totalProfit', 'winRate', 'recentProfit', 'tradesWithSMC', 'allConditionsMet', 'bestAssets', 'worstAssets');
}
    /**
     * Get performance report
     */
    public function getPerformanceReport(): array
    {
        $userId = auth()->id();

        $trades = Trade::where('user_id', $userId)
            ->where('status', TradeStatus::CLOSED)
            ->orderBy('exit_time', 'desc')
            ->get();

        $report = [
            'total_trades' => $trades->count(),
            'total_profit' => $trades->sum('profit_loss'),
            'avg_profit_per_trade' => $trades->count() > 0 ? $trades->sum('profit_loss') / $trades->count() : 0,
            'best_trade' => $trades->sortByDesc('profit_loss')->first(),
            'worst_trade' => $trades->sortBy('profit_loss')->first(),
            'largest_win' => $trades->max('profit_loss'),
            'largest_loss' => $trades->min('profit_loss'),
            'win_rate' => $this->calculateWinRate($trades),
            'profit_factor' => $this->calculateProfitFactor($trades),
            'sharpe_ratio' => $this->calculateSharpeRatio($trades),
            'max_drawdown' => $this->calculateMaxDrawdown($trades),
        ];

        return $report;
    }

    /**
     * Get SMC conditions statistics
     */
    public function getSMCStatistics(): array
    {
        $userId = auth()->id();

        $statistics = [];

        foreach (SMCCondition::all() as $condition) {
            $trueCount = Trade::whereHas('smcAnalysis', fn($q) => $q->where("has_{$condition->value}", true))
                ->where('user_id', $userId)
                ->count();

            $falseCount = Trade::whereHas('smcAnalysis', fn($q) => $q->where("has_{$condition->value}", false))
                ->where('user_id', $userId)
                ->count();

            $total = $trueCount + $falseCount;
            $percentage = $total > 0 ? ($trueCount / $total) * 100 : 0;

            $statistics[$condition->value] = [
                'label' => $condition->label(),
                'description' => $condition->description(),
                'true_count' => $trueCount,
                'false_count' => $falseCount,
                'percentage' => round($percentage, 2),
            ];
        }

        // Trades with all conditions met
        $allConditionsMet = Trade::whereHas('smcAnalysis', fn($q) => $q->where('all_conditions_met', true))
            ->where('user_id', $userId)
            ->count();

        $allConditionsMetTrades = Trade::whereHas('smcAnalysis', fn($q) => $q->where('all_conditions_met', true))
            ->where('user_id', $userId)
            ->with(['smcAnalysis'])
            ->get();

        $allConditionsWinRate = $allConditionsMet > 0 ?
            ($allConditionsMetTrades->where('profit_loss', '>', 0)->count() / $allConditionsMet) * 100 : 0;

        $allConditionsAvgProfit = $allConditionsMet > 0 ?
            $allConditionsMetTrades->avg('profit_loss') : 0;

        return [
            'conditions' => $statistics,
            'all_conditions_met' => $allConditionsMet,
            'all_conditions_win_rate' => round($allConditionsWinRate, 2),
            'all_conditions_avg_profit' => round($allConditionsAvgProfit, 2),
        ];
    }

    /**
     * Get monthly performance
     */
    protected function getMonthlyPerformance(): Collection
    {
        $userId = auth()->id();

        $results = Trade::where('user_id', $userId)
            ->where('status', TradeStatus::CLOSED)
            ->selectRaw('DATE_FORMAT(exit_time, \'%Y-%m\') as month, SUM(profit_loss) as profit, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        // Fill missing months
        $allMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $month = now()->subMonths($i)->format('Y-m');
            $allMonths[$month] = [
                'month' => $month,
                'profit' => 0,
                'count' => 0,
            ];
        }

        foreach ($results as $result) {
            if (isset($allMonths[$result->month])) {
                $allMonths[$result->month] = [
                    'month' => $result->month,
                    'profit' => $result->profit,
                    'count' => $result->count,
                ];
            }
        }

        return collect(array_values($allMonths))->sortBy('month')->values();
    }

    /**
     * Get performance by trade direction
     */
    protected function getDirectionPerformance(): array
    {
        $userId = auth()->id();

        $longTrades = Trade::where('user_id', $userId)
            ->where('status', TradeStatus::CLOSED)
            ->where('direction', TradeDirection::LONG)
            ->get();

        $shortTrades = Trade::where('user_id', $userId)
            ->where('status', TradeStatus::CLOSED)
            ->where('direction', TradeDirection::SHORT)
            ->get();

        return [
            'long' => [
                'count' => $longTrades->count(),
                'profit' => $longTrades->sum('profit_loss'),
                'win_rate' => $this->calculateWinRate($longTrades),
                'avg_profit' => $longTrades->count() > 0 ? $longTrades->avg('profit_loss') : 0,
            ],
            'short' => [
                'count' => $shortTrades->count(),
                'profit' => $shortTrades->sum('profit_loss'),
                'win_rate' => $this->calculateWinRate($shortTrades),
                'avg_profit' => $shortTrades->count() > 0 ? $shortTrades->avg('profit_loss') : 0,
            ],
        ];
    }

    /**
     * Get performance by asset type
     */
    protected function getAssetTypePerformance(): array
    {
        $userId = auth()->id();

        $results = Trade::where('user_id', $userId)
            ->where('status', TradeStatus::CLOSED)
            ->groupBy('asset_type')
            ->selectRaw('asset_type, SUM(profit_loss) as profit, COUNT(*) as count')
            ->get();

        $performance = [];
        foreach ($results as $result) {
            $performance[$result->asset_type] = [
                'profit' => $result->profit,
                'count' => $result->count,
            ];
        }

        return $performance;
    }

    /**
     * Calculate win rate
     */
    protected function calculateWinRate(Collection $trades): float
    {
        $profitable = $trades->where('profit_loss', '>', 0)->count();
        $total = $trades->count();

        return $total > 0 ? ($profitable / $total) * 100 : 0;
    }

    /**
     * Calculate profit factor
     */
    protected function calculateProfitFactor(Collection $trades): float
    {
        $totalProfit = $trades->where('profit_loss', '>', 0)->sum('profit_loss');
        $totalLoss = abs($trades->where('profit_loss', '<', 0)->sum('profit_loss'));

        return $totalLoss > 0 ? $totalProfit / $totalLoss : 0;
    }

    /**
     * Calculate Sharpe ratio (simplified)
     */
    protected function calculateSharpeRatio(Collection $trades): float
    {
        if ($trades->count() < 2) {
            return 0;
        }

        $returns = $trades->map(fn($trade) => $trade->profit_loss_percentage)->toArray();
        $avgReturn = array_sum($returns) / count($returns);
        $stdDev = stats_standard_deviation($returns);

        return $stdDev > 0 ? ($avgReturn / $stdDev) : 0;
    }

    /**
     * Calculate maximum drawdown
     */
    protected function calculateMaxDrawdown(Collection $trades): float
    {
        $cumulative = [];
        $runningSum = 0;

        foreach ($trades->sortBy('exit_time') as $trade) {
            $runningSum += $trade->profit_loss;
            $cumulative[] = $runningSum;
        }

        if (empty($cumulative)) {
            return 0;
        }

        $peak = max($cumulative);
        $trough = min($cumulative);

        return $peak > 0 ? (($trough - $peak) / $peak) * 100 : 0;
    }

    /**
     * Get decision assistant data with condition-based insights
     */
    public function getDecisionAssistantData(): array
    {
        $userId = auth()->id();
        $conditionMetrics = [];

        // 1. Analyze each condition individually
        foreach (SMCCondition::all() as $condition) {
            $conditionValue = $condition->value;
            
            // Trades where condition is TRUE
            $tradesWithCondition = Trade::whereHas('smcAnalysis', 
                fn($q) => $q->where("has_{$conditionValue}", true)
            )->where('user_id', $userId)->get();
            
            // Trades where condition is FALSE  
            $tradesWithoutCondition = Trade::whereHas('smcAnalysis',
                fn($q) => $q->where("has_{$conditionValue}", false)
            )->where('user_id', $userId)->get();

            $totalWithCondition = $tradesWithCondition->count();
            $totalWithoutCondition = $tradesWithoutCondition->count();

            // Win rate with condition
            $winsWithCondition = $tradesWithCondition->where('profit_loss', '>', 0)->count();
            $winRateWithCondition = $totalWithCondition > 0 ? ($winsWithCondition / $totalWithCondition) * 100 : 0;

            // Profit metrics with condition
            $profitWithCondition = $tradesWithCondition->sum('profit_loss');
            $avgProfitWithCondition = $totalWithCondition > 0 ? $profitWithCondition / $totalWithCondition : 0;

            // Profit without condition (for comparison)
            $profitWithoutCondition = $tradesWithoutCondition->sum('profit_loss');
            $avgProfitWithoutCondition = $totalWithoutCondition > 0 ? $profitWithoutCondition / $totalWithoutCondition : 0;

            $conditionMetrics[$conditionValue] = [
                'label' => $condition->label(),
                'description' => $condition->description(),
                'trades_with' => $totalWithCondition,
                'trades_without' => $totalWithoutCondition,
                'win_rate_with' => round($winRateWithCondition, 2),
                'win_rate_without' => round($this->calculateWinRate($tradesWithoutCondition), 2),
                'avg_profit_with' => round($avgProfitWithCondition, 2),
                'avg_profit_without' => round($avgProfitWithoutCondition, 2),
                'total_profit_with' => round($profitWithCondition, 2),
                'total_profit_without' => round($profitWithoutCondition, 2),
                'profitability_improvement' => round($avgProfitWithCondition - $avgProfitWithoutCondition, 2),
                'impact_score' => $this->calculateImpactScore($winRateWithCondition, $avgProfitWithCondition, $totalWithCondition),
            ];
        }

        // Sort by impact score
        usort($conditionMetrics, fn($a, $b) => $b['impact_score'] <=> $a['impact_score']);

        // 2. Analyze best combinations
        $bestCombinations = $this->getBestConditionCombinations($userId);

        // 3. Symbol heatmap
        $symbolHeatmap = $this->getSymbolConditionHeatmap($userId);

        // 4. Recommendations
        $recommendations = $this->generateRecommendations($conditionMetrics, $bestCombinations);

        return [
            'condition_metrics' => $conditionMetrics,
            'best_combinations' => $bestCombinations,
            'symbol_heatmap' => $symbolHeatmap,
            'recommendations' => $recommendations,
        ];
    }

    /**
     * Calculate impact score for a condition (0-100)
     */
    private function calculateImpactScore(float $winRate, float $avgProfit, int $tradeCount): float
    {
        // Weight: win rate (50%), avg profit (30%), trade count confidence (20%)
        $winRateScore = min($winRate, 100) * 0.5;
        $profitScore = max(0, min($avgProfit, 100)) * 0.3; // Normalize profit score
        $confidenceScore = min($tradeCount / 10, 1) * 100 * 0.2; // Higher trade count = higher confidence

        return min($winRateScore + $profitScore + $confidenceScore, 100);
    }

    /**
     * Get best condition combinations
     */
    private function getBestConditionCombinations(int $userId): array
    {
        $combinations = [];
        $conditionEnums = SMCCondition::all();
        $conditions = array_map(fn($c) => $c->value, $conditionEnums);

        // Analyze 2-condition combinations
        for ($i = 0; $i < count($conditions); $i++) {
            for ($j = $i + 1; $j < count($conditions); $j++) {
                $cond1 = $conditions[$i];
                $cond2 = $conditions[$j];

                $trades = Trade::whereHas('smcAnalysis', function ($q) use ($cond1, $cond2) {
                    $q->where("has_{$cond1}", true)->where("has_{$cond2}", true);
                })->where('user_id', $userId)->get();

                $tradeCount = $trades->count();
                if ($tradeCount >= 2) { // Only include if at least 2 trades
                    $winRate = $this->calculateWinRate($trades);
                    $avgProfit = $trades->count() > 0 ? $trades->avg('profit_loss') : 0;

                    $combinations[] = [
                        'conditions' => [$cond1, $cond2],
                        'condition_labels' => [
                            SMCCondition::tryFrom($cond1)?->label() ?? $cond1,
                            SMCCondition::tryFrom($cond2)?->label() ?? $cond2,
                        ],
                        'trades' => $tradeCount,
                        'win_rate' => round($winRate, 2),
                        'avg_profit' => round($avgProfit, 2),
                        'total_profit' => round($trades->sum('profit_loss'), 2),
                    ];
                }
            }
        }

        // Sort by win rate and profit
        usort($combinations, function($a, $b) {
            $scoreA = ($a['win_rate'] * 0.6) + (max(0, $a['avg_profit']) * 0.4);
            $scoreB = ($b['win_rate'] * 0.6) + (max(0, $b['avg_profit']) * 0.4);
            return $scoreB <=> $scoreA;
        });

        return array_slice($combinations, 0, 5); // Return top 5
    }

    /**
     * Get symbol/condition heatmap
     */
    private function getSymbolConditionHeatmap(int $userId): array
    {
        $heatmap = [];
        $conditionEnums = SMCCondition::all();
        $conditions = array_map(fn($c) => $c->value, $conditionEnums);

        $symbols = Trade::where('user_id', $userId)
            ->distinct()
            ->pluck('symbol')
            ->toArray();

        foreach ($symbols as $symbol) {
            $heatmap[$symbol] = [];

            foreach ($conditions as $condition) {
                $trades = Trade::where('symbol', $symbol)
                    ->where('user_id', $userId)
                    ->whereHas('smcAnalysis', fn($q) => $q->where("has_{$condition}", true))
                    ->get();

                $winRate = $this->calculateWinRate($trades);
                $avgProfit = $trades->count() > 0 ? $trades->avg('profit_loss') : 0;

                $heatmap[$symbol][$condition] = [
                    'trades' => $trades->count(),
                    'win_rate' => round($winRate, 2),
                    'avg_profit' => round($avgProfit, 2),
                ];
            }
        }

        return $heatmap;
    }

    /**
     * Generate recommendations based on analysis
     */
    private function generateRecommendations(array $conditionMetrics, array $bestCombinations): array
    {
        $recommendations = [];

        // 1. Best performing conditions
        if (!empty($conditionMetrics)) {
            $topCondition = reset($conditionMetrics);
            if ($topCondition['impact_score'] > 50) {
                $recommendations[] = [
                    'type' => 'primary_condition',
                    'title' => 'Primary Entry Signal',
                    'description' => "Focus on {$topCondition['label']} - it shows {$topCondition['win_rate_with']}% win rate with {$topCondition['avg_profit_with']}% average profit.",
                    'condition' => $topCondition['label'],
                    'priority' => 'high',
                ];
            }
        }

        // 2. Best combination
        if (!empty($bestCombinations)) {
            $topCombo = reset($bestCombinations);
            if ($topCombo['win_rate'] > 60 && $topCombo['trades'] >= 3) {
                $recommendations[] = [
                    'type' => 'best_combo',
                    'title' => 'High Probability Setup',
                    'description' => "Combination of {$topCombo['condition_labels'][0]} + {$topCombo['condition_labels'][1]} shows {$topCombo['win_rate']}% win rate ({$topCombo['trades']} trades).",
                    'conditions' => $topCombo['condition_labels'],
                    'priority' => 'high',
                ];
            }
        }

        // 3. Conditions to avoid
        $worstCondition = end($conditionMetrics);
        if ($worstCondition['win_rate_with'] < 40 && $worstCondition['trades_with'] > 3) {
            $recommendations[] = [
                'type' => 'caution',
                'title' => 'Low Probability Condition',
                'description' => "{$worstCondition['label']} historically shows only {$worstCondition['win_rate_with']}% win rate. Consider avoiding or combining with other signals.",
                'condition' => $worstCondition['label'],
                'priority' => 'medium',
            ];
        }

        // 4. Trade count insights
        $totalTrades = array_reduce($conditionMetrics, fn($sum, $item) => $sum + $item['trades_with'], 0);
        if ($totalTrades < 10) {
            $recommendations[] = [
                'type' => 'data',
                'title' => 'Limited Historical Data',
                'description' => "Only {$totalTrades} trades analyzed. Collect more trade data for more reliable recommendations.",
                'priority' => 'low',
            ];
        }

        return $recommendations;
    }
}

// Helper function for standard deviation
if (!function_exists('stats_standard_deviation')) {
    function stats_standard_deviation(array $array): float
    {
        $count = count($array);
        if ($count === 0) {
            return 0;
        }

        $mean = array_sum($array) / $count;
        $sum = 0;

        foreach ($array as $value) {
            $sum += pow($value - $mean, 2);
        }

        return sqrt($sum / $count);
    }
}