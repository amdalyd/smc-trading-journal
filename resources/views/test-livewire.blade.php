<x-app-layout>
    <x-slot name="header">
        <h2>Test Livewire Components</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <h3>Test DashboardStats</h3>
            <livewire:dashboard-stats />

            <hr>

            <h3>Test TradeList</h3>
            <livewire:trade-list :perPage="5" />

            <hr>

            <h3>Test SMCAnalysisDisplay</h3>
            @if(\App\Modules\Trading\Models\Trade::first())
                <livewire:smc-analysis-display :trade="\App\Modules\Trading\Models\Trade::first()" />
            @else
                <p>No trades found. Create one first.</p>
            @endif
        </div>
    </div>
</x-app-layout>