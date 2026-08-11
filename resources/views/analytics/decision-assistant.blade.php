<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Decision Assistant - SMC Analysis</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Livewire Component with Quick Insights -->
            <div class="mb-8">
                <livewire:decision-insights />
            </div>

            <!-- Recommendations Section -->
            @if (!empty($data['recommendations']))
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">🎯 Recommendations</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($data['recommendations'] as $rec)
                            <div class="rounded-lg p-4 border-l-4 @if($rec['priority'] === 'high') bg-blue-50 border-blue-500 @elseif($rec['priority'] === 'medium') bg-yellow-50 border-yellow-500 @else bg-gray-50 border-gray-400 @endif">
                                <h4 class="font-semibold text-gray-900 mb-1">{{ $rec['title'] }}</h4>
                                <p class="text-sm text-gray-700">{{ $rec['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Condition Metrics Table -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📈 Condition Performance Metrics</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Condition</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Trades</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Win Rate</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Avg Profit</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Total Profit</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">Impact Score</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-700">vs No Condition</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['condition_metrics'] as $key => $metric)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900">{{ $metric['label'] }}</div>
                                        <div class="text-xs text-gray-500">{{ $metric['description'] }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">{{ $metric['trades_with'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="font-semibold @if($metric['win_rate_with'] > 60) text-green-600 @elseif($metric['win_rate_with'] > 45) text-yellow-600 @else text-red-600 @endif">
                                            {{ $metric['win_rate_with'] }}%
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="@if($metric['avg_profit_with'] > 0) text-green-600 @else text-red-600 @endif font-semibold">
                                            {{ $metric['avg_profit_with'] }}%
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="@if($metric['total_profit_with'] > 0) text-green-600 @else text-red-600 @endif font-semibold">
                                            {{ number_format($metric['total_profit_with'], 2) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <div class="w-16 h-2 bg-gray-200 rounded-full">
                                                <div class="h-2 bg-gradient-to-r from-red-500 to-green-500 rounded-full" style="width: {{ min($metric['impact_score'], 100) }}%"></div>
                                            </div>
                                            <span class="font-semibold text-gray-700 w-10 text-right">{{ round($metric['impact_score']) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="@if($metric['profitability_improvement'] > 0) text-green-600 @else text-red-600 @endif font-semibold">
                                            {{ $metric['profitability_improvement'] > 0 ? '+' : '' }}{{ $metric['profitability_improvement'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Best Combinations -->
            @if (!empty($data['best_combinations']))
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">⚡ Best Condition Combinations</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($data['best_combinations'] as $combo)
                            <div class="border-2 border-green-200 rounded-lg p-4 bg-green-50">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="inline-block bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $combo['win_rate'] }}% Win Rate
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <p class="text-sm font-semibold text-gray-700">Conditions:</p>
                                    <div class="flex flex-wrap gap-2 mt-1">
                                        @foreach ($combo['condition_labels'] as $label)
                                            <span class="bg-green-200 text-green-800 text-xs px-2 py-1 rounded">{{ $label }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="border-t border-green-200 pt-3 text-sm">
                                    <div class="flex justify-between mb-1">
                                        <span class="text-gray-600">Trades:</span>
                                        <span class="font-semibold">{{ $combo['trades'] }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Avg Profit:</span>
                                        <span class="font-semibold @if($combo['avg_profit'] > 0) text-green-600 @else text-red-600 @endif">
                                            {{ $combo['avg_profit'] }}%
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Total Profit:</span>
                                        <span class="font-semibold @if($combo['total_profit'] > 0) text-green-600 @else text-red-600 @endif">
                                            {{ number_format($combo['total_profit'], 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Symbol/Condition Heatmap -->
            @if (!empty($data['symbol_heatmap']))
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">🔥 Symbol Performance Heatmap</h3>
                    <div class="space-y-6">
                        @foreach ($data['symbol_heatmap'] as $symbol => $conditions)
                            <div class="border rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 mb-3">{{ $symbol }}</h4>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-xs">
                                        <thead class="bg-gray-50 border-b">
                                            <tr>
                                                <th class="px-3 py-2 text-left">Condition</th>
                                                <th class="px-3 py-2 text-center">Trades</th>
                                                <th class="px-3 py-2 text-center">Win Rate</th>
                                                <th class="px-3 py-2 text-center">Avg Profit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($conditions as $conditionKey => $data_point)
                                                <tr class="border-b hover:bg-gray-50">
                                                    <td class="px-3 py-2 text-sm capitalize">{{ str_replace('_', ' ', $conditionKey) }}</td>
                                                    <td class="px-3 py-2 text-center">{{ $data_point['trades'] }}</td>
                                                    <td class="px-3 py-2 text-center">
                                                        <span class="@if($data_point['win_rate'] > 60) text-green-600 @elseif($data_point['win_rate'] > 45) text-yellow-600 @else text-red-600 @endif font-semibold">
                                                            {{ $data_point['win_rate'] }}%
                                                        </span>
                                                    </td>
                                                    <td class="px-3 py-2 text-center">
                                                        <span class="@if($data_point['avg_profit'] > 0) text-green-600 @else text-red-600 @endif font-semibold">
                                                            {{ $data_point['avg_profit'] }}%
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
