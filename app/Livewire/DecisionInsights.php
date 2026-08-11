<?php

namespace App\Livewire;

use Livewire\Component;
use App\Modules\Analytics\Services\AnalyticsService;

class DecisionInsights extends Component
{
    public array $data = [];
    public ?string $selectedSymbol = null;
    public ?string $selectedCondition = null;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $this->data = app(AnalyticsService::class)->getDecisionAssistantData();
    }

    public function refreshData(): void
    {
        $this->loadData();
        $this->dispatch('notify', 'Data refreshed successfully!');
    }

    public function render()
    {
        return view('livewire.decision-insights');
    }
}
