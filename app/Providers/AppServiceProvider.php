<?php

namespace App\Providers;

use App\Livewire\DashboardStats;
use App\Livewire\SMCAnalysisDisplay;
use App\Livewire\TradeForm;
use App\Livewire\TradeList;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Modules\SMC\Contracts\SMCValidatorInterface::class,
            \App\Modules\SMC\Services\SMCValidatorService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('dashboard-stats', DashboardStats::class);
        Livewire::component('trade-list', TradeList::class);
        Livewire::component('trade-form', TradeForm::class);
        Livewire::component('smc-analysis-display', SMCAnalysisDisplay::class);
    }
}
