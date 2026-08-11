<?php

namespace App\Modules\SMC\Controllers;

use App\Modules\SMC\Models\SMCAnalysis;
use App\Modules\SMC\Services\AutoSMCAnalysisService;
use App\Modules\Trading\Models\Trade;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request; 


class SMCAnalysisController extends Controller
{
    public function __construct(
        private AutoSMCAnalysisService $analysisService
    ) {
    }

    /**
     * Display SMC analysis for a trade
     */
    // public function show(Trade $trade): View
    // {
    //     $this->authorize('view', $trade);

    //     $analysis = $trade->smcAnalysis ?? $this->analysisService->analyzeTrade($trade);
    //     $detailedAnalysis = $this->analysisService->getDetailedAnalysis($trade);

    //     return view('smc.analysis.show', compact('trade', 'analysis', 'detailedAnalysis'));
    // }

        public function show(Trade $trade): View
    {
        $this->authorize('view', $trade);
        $analysis = $trade->smcAnalysis ?? $this->analysisService->analyzeTrade($trade);
        $detailedAnalysis = $this->analysisService->getDetailedAnalysis($trade);
        return view('smc.analysis.show', compact('trade', 'analysis', 'detailedAnalysis'));
    }


    /**
     * Re-analyze a trade
     */
    public function reanalyze(Trade $trade): RedirectResponse
    {
        $this->authorize('update', $trade);

        $this->analysisService->analyzeTrade($trade);

        return redirect()
            ->route('trades.smc.show', $trade)
            ->with('success', 'SMC analysis refreshed successfully!');
    }

    /**
     * Manual override of SMC conditions
     */
    public function update(SMCAnalysis $analysis, Request $request): RedirectResponse
    {
        $this->authorize('update', $analysis->trade);

        $validated = $request->validate([
            'has_liquidity_sweep' => ['boolean'],
            'has_break_of_structure' => ['boolean'],
            'has_change_of_character' => ['boolean'],
            'has_fvg' => ['boolean'],
            'has_order_block' => ['boolean'],
            'analysis_notes' => ['nullable', 'string'],
        ]);

        $validated['all_conditions_met'] = (
            ($validated['has_liquidity_sweep'] ?? false) &&
            ($validated['has_break_of_structure'] ?? false) &&
            ($validated['has_change_of_character'] ?? false) &&
            ($validated['has_fvg'] ?? false) &&
            ($validated['has_order_block'] ?? false)
        );

        $validated['validation_score'] = (
            ($validated['has_liquidity_sweep'] ? 20 : 0) +
            ($validated['has_break_of_structure'] ? 20 : 0) +
            ($validated['has_change_of_character'] ? 20 : 0) +
            ($validated['has_fvg'] ? 20 : 0) +
            ($validated['has_order_block'] ? 20 : 0)
        );

        $analysis->update($validated);

        return redirect()
            ->route('trades.smc.show', $analysis->trade)
            ->with('success', 'SMC analysis updated successfully!');
    }

    /**
     * Re-analyze all trades
     */
    public function reanalyzeAll(): RedirectResponse
    {
        $count = $this->analysisService->reanalyzeAllTrades();

        return redirect()
            ->route('analytics.smc-statistics')
            ->with('success', "Successfully reanalyzed $count trades with deterministic SMC rules!");
    }

    /**
     * Get all trades with all SMC conditions met
     */
    public function highProbabilityTrades(Request $request): View
    {
        $trades = $this->analysisService->getHighProbabilityTrades(20);

        return view('smc.analysis.high-probability', compact('trades'));
    }
}