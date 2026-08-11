<?php
namespace App\Livewire;
use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Models\Trade;
use Livewire\Component;
use Livewire\WithPagination;

class TradeList extends Component
{
    use WithPagination;
    public $filters = ['status' => '', 'direction' => '', 'asset_type' => '', 'symbol' => '', 'start_date' => '', 'end_date' => ''];
    public $perPage = 20;
    public $sortField = 'entry_time';
    public $sortDirection = 'desc';
    protected $queryString = ['filters' => ['except' => ['']], 'sortField' => ['except' => 'entry_time'], 'sortDirection' => ['except' => 'desc']];

    public function render()
    {
        return view('livewire.trade-list', [
            'trades' => $this->getTrades(),
            'stats' => $this->getStats(),
        ]);
    }

    public function getTrades()
    {
        $query = Trade::query()->where('user_id', auth()->id())->with(['smcAnalysis', 'tradeImages']);
        if ($this->filters['status']) $query->where('status', $this->filters['status']);
        if ($this->filters['direction']) $query->where('direction', $this->filters['direction']);
        if ($this->filters['asset_type']) $query->where('asset_type', $this->filters['asset_type']);
        if ($this->filters['symbol']) $query->where('symbol', 'like', '%' . $this->filters['symbol'] . '%');
        if ($this->filters['start_date']) $query->where('entry_time', '>=', $this->filters['start_date']);
        if ($this->filters['end_date']) $query->where('entry_time', '<=', $this->filters['end_date']);
        return $query->orderBy($this->sortField, $this->sortDirection)->paginate($this->perPage);
    }

    public function getStats()
    {
        $query = Trade::query()->where('user_id', auth()->id());
        if ($this->filters['status']) $query->where('status', $this->filters['status']);
        if ($this->filters['direction']) $query->where('direction', $this->filters['direction']);
        if ($this->filters['asset_type']) $query->where('asset_type', $this->filters['asset_type']);
        $totalTrades = $query->count();
        $profitableTrades = $query->clone()->profitable()->count();
        $totalProfit = (float) $query->clone()
            ->selectRaw("SUM(CASE WHEN direction = 'long' THEN (exit_price - entry_price) * volume ELSE (entry_price - exit_price) * volume END) as total_profit")
            ->value('total_profit') ?? 0;
        $winRate = $totalTrades > 0 ? ($profitableTrades / $totalTrades) * 100 : 0;

        return [
            'total_trades' => $totalTrades,
            'profitable_trades' => $profitableTrades,
            'total_profit' => $totalProfit,
            'win_rate' => $winRate,
        ];
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'desc';
        }
    }

    public function resetFilters() { $this->reset('filters'); }
    public function updatedFilters() { $this->resetPage(); }
    public function updatedPerPage() { $this->resetPage(); }
}