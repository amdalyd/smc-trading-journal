<?php
namespace App\Livewire;
use App\Modules\SMC\Enums\SMCCondition;
use App\Modules\SMC\Services\AutoSMCAnalysisService;
use App\Modules\Trading\Models\Trade;
use Livewire\Component;

class SMCAnalysisDisplay extends Component
{
    public Trade $trade;
    public $analysis;
    public $detailedAnalysis = [];

    public function mount(Trade $trade, AutoSMCAnalysisService $analysisService)
    {
        $this->trade = $trade;
        $this->analysis = $trade->smcAnalysis ?? $analysisService->analyzeTrade($trade);
        $this->detailedAnalysis = $analysisService->getDetailedAnalysis($trade);
    }

    public function render() { return view('livewire.smc-analysis-display', ['conditions' => SMCCondition::all()]); }

    public function reanalyze(AutoSMCAnalysisService $analysisService)
    {
        $this->analysis = $analysisService->analyzeTrade($this->trade);
        $this->detailedAnalysis = $analysisService->getDetailedAnalysis($this->trade);
        session()->flash('success', 'SMC analysis refreshed!');
    }
}