<?php
namespace App\Livewire;
use App\Modules\SMC\Services\AutoSMCAnalysisService;
use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use App\Modules\Trading\Models\Trade;
use App\Modules\Trading\Models\TradeImage;
use Livewire\Component;
use Livewire\WithFileUploads;

class TradeForm extends Component
{
    use WithFileUploads;
    public $trade;
    public $symbol = ''; public $asset_type = AssetType::FOREX; public $direction = TradeDirection::LONG;
    public $entry_price = 0; public $exit_price = null; public $stop_loss = null; public $take_profit = null;
    public $volume = 1; public $leverage = 1; public $entry_time; public $exit_time = null;
    public $status = TradeStatus::OPEN; public $notes = ''; public $broker = ''; public $timeframe = ''; public $strategy = '';
    public $images = []; public $imageDescriptions = [];

    protected $rules = [
        'symbol' => ['required', 'string', 'max:20'],
        'asset_type' => ['required'],
        'direction' => ['required'],
        'entry_price' => ['required', 'numeric', 'min:0'],
        'volume' => ['required', 'numeric', 'min:0'],
        'leverage' => ['nullable', 'integer', 'min:1', 'max:100'],
        'stop_loss' => ['nullable', 'numeric', 'min:0'],
        'take_profit' => ['nullable', 'numeric', 'min:0'],
        'entry_time' => ['required', 'date'],
        'exit_time' => ['nullable', 'date', 'after_or_equal:entry_time'],
        'exit_price' => ['nullable', 'numeric', 'min:0'],
        'status' => ['required'],
        'notes' => ['nullable', 'string', 'max:5000'],
        'broker' => ['nullable', 'string', 'max:100'],
        'timeframe' => ['nullable', 'string', 'max:20'],
        'strategy' => ['nullable', 'string', 'max:100'],
    ];

    public function mount(Trade $trade = null)
    {
        if ($trade) {
            $this->trade = $trade;
            $this->symbol = $trade->symbol; $this->asset_type = $trade->asset_type; $this->direction = $trade->direction;
            $this->entry_price = $trade->entry_price; $this->exit_price = $trade->exit_price; $this->stop_loss = $trade->stop_loss;
            $this->take_profit = $trade->take_profit; $this->volume = $trade->volume; $this->leverage = $trade->leverage;
            $this->entry_time = $trade->entry_time?->format('Y-m-d\TH:i'); $this->exit_time = $trade->exit_time?->format('Y-m-d\TH:i');
            $this->status = $trade->status; $this->notes = $trade->notes; $this->broker = $trade->broker;
            $this->timeframe = $trade->timeframe; $this->strategy = $trade->strategy;
        } else {
            $this->entry_time = now()->format('Y-m-d\TH:i');
        }
    }

    public function render()
    {
        return view('livewire.trade-form', [
            'assetTypes' => AssetType::cases(),
            'directions' => TradeDirection::cases(),
            'statuses' => TradeStatus::cases(),
        ]);
    }

    public function submit(AutoSMCAnalysisService $analysisService)
    {
        $this->validate();
        $data = ['user_id' => auth()->id(), 'symbol' => $this->symbol, 'asset_type' => $this->asset_type, 'direction' => $this->direction,
            'entry_price' => $this->entry_price, 'exit_price' => $this->exit_price, 'stop_loss' => $this->stop_loss,
            'take_profit' => $this->take_profit, 'volume' => $this->volume, 'leverage' => $this->leverage,
            'entry_time' => $this->entry_time, 'exit_time' => $this->exit_time, 'status' => $this->status,
            'notes' => $this->notes, 'broker' => $this->broker, 'timeframe' => $this->timeframe, 'strategy' => $this->strategy];

        $isUpdate = (bool) $this->trade;
        if ($this->trade) {
            $this->trade->update($data);
            $trade = $this->trade;
        } else {
            $trade = Trade::create($data);
        }

        if (!empty($this->images)) {
            foreach ($this->images as $index => $image) {
                $path = $image->store('trade-images/' . $trade->id, 'public');
                TradeImage::create(['trade_id' => $trade->id, 'path' => $path, 'original_name' => $image->getClientOriginalName(), 'mime_type' => $image->getClientMimeType(), 'size' => $image->getSize(), 'description' => $this->imageDescriptions[$index] ?? '']);
            }
        }
        $analysisService->analyzeTrade($trade);

        // ✅ Enhanced flash messages matching TradeController
        if ($isUpdate) {
            session()->flash('success', "✅ Trade mis à jour avec succès! {$trade->symbol} - SMC Analysis actualisée.");
            $this->reset();
            $this->entry_time = now()->format('Y-m-d\TH:i');
            $this->dispatch('reload-page');
            return redirect()->route('trades.index');
        } else {
            session()->flash('success', "✅ Trade créé avec succès! {$trade->symbol} ({$trade->direction->value}) - SMC Analysis complétée.");
            $this->reset();
            $this->entry_time = now()->format('Y-m-d\TH:i');
            return redirect()->route('trades.show', $trade);
        }
    }

    public function removeImage($index)
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images);
    }

    public function toggleForm()
    {
        if ($this->trade) {
            return redirect()->route('trades.show', $this->trade);
        }

        return redirect()->route('trades.index');
    }
}
