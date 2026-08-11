<?php

namespace App\Modules\Analytics\Controllers;

use App\Modules\Analytics\Services\AnalyticsService;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $analyticsService) {}

    public function dashboard(): View
    {
        return view('analytics.dashboard', ['data' => $this->analyticsService->getDashboardData()]);
    }

    public function performance(): View
    {
        return view('analytics.performance', ['data' => $this->analyticsService->getPerformanceReport()]);
    }

    public function smcStatistics(): View
    {
        return view('analytics.smc-statistics', ['data' => $this->analyticsService->getSMCStatistics()]);
    }

    public function decisionAssistant(): View
    {
        return view('analytics.decision-assistant', ['data' => $this->analyticsService->getDecisionAssistantData()]);
    }
}