<?php

namespace App\Modules\Trading\Services;

use App\Modules\Trading\Models\Trade;
use App\Modules\Trading\Models\TradeImage;
use App\Modules\Trading\Enums\TradeStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TradeService
{
    /**
     * Get filtered trades for the current user
     */
    public function getFilteredTrades(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = Trade::query()->where('user_id', auth()->id());

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['direction'])) {
            $query->where('direction', $filters['direction']);
        }

        if (isset($filters['asset_type'])) {
            $query->where('asset_type', $filters['asset_type']);
        }

        if (isset($filters['symbol'])) {
            $query->where('symbol', 'like', '%' . $filters['symbol'] . '%');
        }

        if (isset($filters['start_date'])) {
            $query->where('entry_time', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('entry_time', '<=', $filters['end_date']);
        }

        return $query->with(['smcAnalysis', 'tradeImages'])
            ->orderBy('entry_time', 'desc')
         ->paginate(10);
        
    }

    /**
     * Get trade statistics
     */
    public function getTradeStatistics(array $filters = []): array
    {
        $query = Trade::query()->where('user_id', auth()->id());

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (isset($filters['direction'])) {
            $query->where('direction', $filters['direction']);
        }
        if (isset($filters['asset_type'])) {
            $query->where('asset_type', $filters['asset_type']);
        }
        if (isset($filters['start_date'])) {
            $query->where('entry_time', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date'])) {
            $query->where('entry_time', '<=', $filters['end_date']);
        }

        $totalTrades = $query->count();
        $profitableTrades = $query->clone()->profitable()->count();
        $losingTrades = $query->clone()->losing()->count();
       // $totalProfit = $query->clone()->sum('profit_loss');
       $totalProfit = (float) $query->clone()
    ->selectRaw('SUM(CASE WHEN direction = \'long\' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as total_profit')
    ->value('total_profit') ?? 0;
        $winRate = $totalTrades > 0 ? ($profitableTrades / $totalTrades) * 100 : 0;

        $tradesWithSMC = Trade::whereHas('smcAnalysis', function ($q) use ($filters) {
            if (isset($filters['status'])) $q->whereHas('trade', fn($q2) => $q2->where('status', $filters['status']));
        })->where('user_id', auth()->id())->count();

        $allConditionsMet = Trade::whereHas('smcAnalysis', fn($q) => $q->where('all_conditions_met', true))
            ->where('user_id', auth()->id())->count();

        return [
            'total_trades' => $totalTrades,
            'profitable_trades' => $profitableTrades,
            'losing_trades' => $losingTrades,
            'total_profit' => $totalProfit,
            'win_rate' => round($winRate, 2),
            'avg_profit' => $profitableTrades > 0 ? $totalProfit / $profitableTrades : 0,
            'trades_with_smc' => $tradesWithSMC,
            'all_conditions_met' => $allConditionsMet,
        ];
    }

    /**
     * Create a new trade
     */
    public function createTrade(array $data): Trade
    {
        return Trade::create($data);
    }

    /**
     * Update a trade
     */
    public function updateTrade(Trade $trade, array $data): Trade
    {
        $trade->update($data);
        return $trade;
    }

    /**
     * Close a trade
     */
    public function closeTrade(Trade $trade, array $data): Trade
    {
        $trade->update([
            'exit_price' => $data['exit_price'],
            'exit_time' => $data['exit_time'],
            'status' => TradeStatus::CLOSED,
            'notes' => $data['notes'] ?? $trade->notes,
        ]);

        return $trade;
    }

    /**
     * Delete a trade
     */
    public function deleteTrade(Trade $trade): void
    {
        // Delete associated images
        foreach ($trade->tradeImages as $image) {
            Storage::delete($image->path);
            $image->delete();
        }

        // Delete SMC analysis
        if ($trade->smcAnalysis) {
            $trade->smcAnalysis->delete();
        }

        $trade->delete();
    }

    /**
     * Upload trade images
     */
    public function uploadTradeImages(Trade $trade, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('trade-images/' . $trade->id, 'public');

            TradeImage::create([
                'trade_id' => $trade->id,
                'path' => $path,
                'original_name' => $image->getClientOriginalName(),
                'mime_type' => $image->getClientMimeType(),
                'size' => $image->getSize(),
            ]);
        }
    }

    /**
     * Export trades to CSV
     */
    public function exportTrades(array $filters = []): StreamedResponse
    {
        $trades = $this->getFilteredTrades($filters);

        $csv = Writer::createFromString('');
        $csv->insertOne([
            'ID', 'Symbol', 'Asset Type', 'Direction', 'Entry Price', 'Exit Price',
            'Volume', 'Leverage', 'Entry Time', 'Exit Time', 'Status',
            'Stop Loss', 'Take Profit', 'P&L', 'P&L %', 'Risk:Reward',
            'SMC Score', 'All Conditions Met', 'Notes'
        ]);

        foreach ($trades as $trade) {
            $csv->insertOne([
                $trade->id,
                $trade->symbol,
                $trade->asset_type->label(),
                $trade->direction->label(),
                $trade->entry_price,
                $trade->exit_price,
                $trade->volume,
                $trade->leverage,
                $trade->entry_time?->format('Y-m-d H:i:s'),
                $trade->exit_time?->format('Y-m-d H:i:s'),
                $trade->status->label(),
                $trade->stop_loss,
                $trade->take_profit,
                $trade->profit_loss,
                round($trade->profit_loss_percentage, 2) . '%',
                round($trade->risk_reward_ratio, 2),
                $trade->smcAnalysis?->validation_score ?? 0,
                $trade->smcAnalysis?->all_conditions_met ? 'Yes' : 'No',
                $trade->notes,
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv->getContent();
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="trades-export-' . date('Y-m-d') . '.csv"');

        return $response;
    }

    /**
     * Get recent trades for dashboard
     */
    public function getRecentTrades(int $limit = 5): Collection
    {
        return Trade::where('user_id', auth()->id())
            ->with(['smcAnalysis'])
            ->orderBy('entry_time', 'desc')
            ->take($limit)
            ->get();
    }

    /**
     * Get best performing trades
     */
    public function getBestTrades(int $limit = 5): Collection
    {
        return Trade::where('user_id', auth()->id())
            ->where('status', TradeStatus::CLOSED)
            ->profitable()
            ->orderBy('profit_loss_percentage', 'desc')
            ->take($limit)
            ->get();
    }
}