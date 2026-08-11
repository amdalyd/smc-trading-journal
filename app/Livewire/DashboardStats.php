<?php

namespace App\Livewire;

use App\Modules\Analytics\Services\AnalyticsService;
use Livewire\Component;

class DashboardStats extends Component
{
    public $data = [];

    public function mount(AnalyticsService $analyticsService)
    {
        $this->data = $analyticsService->getDashboardData();
    }

    public function render()
    {
        return view('livewire.dashboard-stats', [
            'data' => $this->data,
        ]);
    }

    public function refresh(AnalyticsService $analyticsService)
    {
        $this->data = $analyticsService->getDashboardData();
    }
}