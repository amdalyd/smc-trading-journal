<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">High Probability Trades</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div><h3 class="text-lg font-semibold text-gray-900">Trades with All 5 SMC Conditions Met</h3><p class="text-sm text-gray-600">High probability setups</p></div>
            <a href="{{ route('trades.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">Add Trade</a>
        </div>
        @if($trades->count() > 0)
            <div class="space-y-4">@foreach($trades as $trade)
                <div class="border rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex flex-col md:flex-row justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h4 class="text-lg font-semibold text-gray-900">{{ $trade->symbol }}</h4>
                                <span class="ml-2 px-2 py-1 rounded-full text-xs font-medium @if($trade->direction === \App\Modules\Trading\Enums\TradeDirection::LONG) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ $trade->direction->label() }}</span>
                                <span class="ml-2 px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">All SMC Conditions Met</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $trade->asset_type->label() }} | {{ $trade->timeframe }} | {{ $trade->entry_time?->format('M d, Y H:i') }}</p>
                        </div>
                        <div class="flex items-center mt-4 md:mt-0">
                            <div class="text-right mr-4">
                                <div class="text-lg font-bold @if($trade->is_profitable) text-green-600 @else text-red-600 @endif">{{ $trade->is_profitable ? '+' : '' }}{{ number_format($trade->profit_loss_percentage, 2) }}%</div>
                                <div class="text-sm text-gray-500">P&L: {{ number_format($trade->profit_loss, 2) }}</div>
                            </div>
                            <a href="{{ route('trades.show', $trade) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach</div>
            <div class="mt-6">{{ $trades->links() }}</div>
        @else
            <div class="text-center py-12">
                <svg class="h-12 w-12 text-gray-400 mx-auto mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No High Probability Trades Yet</h3>
                <p class="text-gray-600 mb-4">Trades with all 5 SMC conditions met will appear here.</p>
                <a href="{{ route('trades.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700">Create Your First Trade</a>
            </div>
        @endif
    </div></div></div></div>
</x-app-layout>