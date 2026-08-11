<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">SMC Conditions Statistics</h2>
            <a href="{{ route('analytics.decision-assistant') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                Decision Assistant
            </a>
        </div>
    </x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8">
            <livewire:reanalyze-all-trades />
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg p-6 shadow-sm"><dt class="text-sm font-medium text-gray-500 mb-1">Trades with All Conditions</dt><dd class="text-3xl font-bold text-green-600">{{ $data['all_conditions_met'] }}</dd></div>
            <div class="bg-white rounded-lg p-6 shadow-sm"><dt class="text-sm font-medium text-gray-500 mb-1">Win Rate (All)</dt><dd class="text-3xl font-bold text-purple-600">{{ $data['all_conditions_win_rate'] }}%</dd></div>
            <div class="bg-white rounded-lg p-6 shadow-sm"><dt class="text-sm font-medium text-gray-500 mb-1">Avg Profit (All)</dt><dd class="text-3xl font-bold @if($data['all_conditions_avg_profit'] >= 0) text-green-600 @else text-red-600 @endif">{{ number_format($data['all_conditions_avg_profit'], 2) }}</dd></div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6"><h3 class="text-lg font-semibold text-gray-900 mb-6">SMC Conditions Breakdown</h3>
            <div class="space-y-4">@foreach($data['conditions'] as $key => $condition)<div class="border rounded-lg p-4"><div class="flex justify-between items-start"><div class="flex-1"><h4 class="font-medium text-gray-900">{{ $condition['label'] }}</h4><p class="text-sm text-gray-600 mt-1">{{ $condition['description'] }}</p></div><div class="ml-4 text-right"><div class="text-2xl font-bold text-green-600">{{ $condition['true_count'] }}</div><div class="text-sm text-gray-500">{{ $condition['percentage'] }}% of trades</div><div class="w-24 h-2 bg-gray-200 rounded-full mt-2"><div class="h-2 bg-green-500 rounded-full" style="width: {{ $condition['percentage'] }}%"></div></div></div></div></div>@endforeach</div>
        </div></div>
    </div></div>
</x-app-layout>