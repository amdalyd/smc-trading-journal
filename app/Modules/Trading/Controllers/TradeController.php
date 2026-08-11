<?php

namespace App\Modules\Trading\Controllers;

use App\Modules\SMC\Services\AutoSMCAnalysisService;
use App\Modules\Trading\Models\Trade;
use App\Modules\Trading\Requests\StoreTradeRequest;
use App\Modules\Trading\Requests\UpdateTradeRequest;
use App\Modules\Trading\Services\TradeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;


class TradeController extends Controller
{
    public function __construct(
        private TradeService $tradeService,
        private AutoSMCAnalysisService $smcAnalysisService
    ) {
    }

    /**
     * Display a listing of trades
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'status', 'direction', 'asset_type', 'symbol', 'start_date', 'end_date'
        ]);

        $trades = $this->tradeService->getFilteredTrades($filters);

        $stats = $this->tradeService->getTradeStatistics($filters);

        return view('trading.trades.index', compact('trades', 'stats', 'filters'));
    }

    /**
     * Show the form for creating a new trade
     */
    public function create(): View
    {
        return view('trading.trades.create');
    }

    /**
     * Store a newly created trade
     */
    public function store(StoreTradeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;

        $trade = $this->tradeService->createTrade($validated);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $this->tradeService->uploadTradeImages($trade, $request->file('images'));
        }

        // Auto-analyze SMC conditions
        $this->smcAnalysisService->analyzeTrade($trade);

        return redirect()
            ->route('trades.show', $trade)
            ->with('success', "✅ Trade créé avec succès! {$trade->symbol} ({$trade->direction->value}) - SMC Analysis complétée.")
            ->with('trade_id', $trade->id);
    }

    /**
     * Display the specified trade
     */
    public function show(Trade $trade): View
    {
        $this->authorize('view', $trade);

        $analysis = $trade->smcAnalysis ?? $this->smcAnalysisService->analyzeTrade($trade);
        $detailedAnalysis = $this->smcAnalysisService->getDetailedAnalysis($trade);

        return view('trading.trades.show', compact('trade', 'analysis', 'detailedAnalysis'));
    }

    /**
     * Show the form for editing the specified trade
     */
    public function edit(Trade $trade): View
    {
        $this->authorize('update', $trade);

        return view('trading.trades.edit', compact('trade'));
    }

    /**
     * Update the specified trade
     */
    public function update(UpdateTradeRequest $request, Trade $trade): RedirectResponse
    {
        $this->authorize('update', $trade);

        $validated = $request->validated();

        $this->tradeService->updateTrade($trade, $validated);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $this->tradeService->uploadTradeImages($trade, $request->file('images'));
        }

        // Re-analyze SMC conditions
        $this->smcAnalysisService->analyzeTrade($trade);

        return redirect()
            ->route('trades.index')
            ->with('success', "✅ Trade mis à jour avec succès! {$trade->symbol} - SMC Analysis actualisée.")
            ->with('updated_trade_id', $trade->id);
    }

    /**
     * Remove the specified trade
     */
    public function destroy(Trade $trade): RedirectResponse
    {
        $this->authorize('delete', $trade);

        $symbol = $trade->symbol;
        $this->tradeService->deleteTrade($trade);

        return redirect()
            ->route('trades.index')
            ->with('success', "🗑️ Trade supprimé avec succès! {$symbol}");
    }

    /**
     * Close a trade
     */
    public function close(Trade $trade, Request $request): RedirectResponse
    {
        $this->authorize('update', $trade);

        $validated = $request->validate([
            'exit_price' => ['required', 'numeric', 'min:0'],
            'exit_time' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->tradeService->closeTrade($trade, $validated);
        $this->smcAnalysisService->analyzeTrade($trade);

        $profitStatus = $trade->profit_loss >= 0 ? '✅ Gagnant' : '❌ Perdant';
        return redirect()
            ->route('trades.index')
            ->with('success', "{$profitStatus}! Trade {$trade->symbol} fermé avec P&L: {$trade->profit_loss}");
    }

    /**
     * Export trades to CSV
     */
    public function export(Request $request)
    {
        $filters = $request->only([
            'status', 'direction', 'asset_type', 'start_date', 'end_date'
        ]);

        return $this->tradeService->exportTrades($filters);
    }
}