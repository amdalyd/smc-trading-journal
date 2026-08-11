<div class="space-y-6">
    <!-- Refresh Button -->
    <div class="flex justify-end">
        <button 
            wire:click="refreshData"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm"
        >
            Refresh Data
        </button>
    </div>

    <!-- Top Recommendations Cards -->
    @if (!empty($data['recommendations']))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach (array_slice($data['recommendations'], 0, 2) as $rec)
                <div class="rounded-lg p-4 border-l-4 @if($rec['priority'] === 'high') bg-blue-50 border-blue-500 @elseif($rec['priority'] === 'medium') bg-yellow-50 border-yellow-500 @else bg-gray-50 border-gray-400 @endif">
                    <h4 class="font-semibold text-gray-900 mb-1">{{ $rec['title'] }}</h4>
                    <p class="text-sm text-gray-700">{{ $rec['description'] }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg p-4 shadow-sm border-t-4 border-blue-500">
            <p class="text-gray-600 text-sm font-medium">Total Conditions</p>
            <p class="text-3xl font-bold text-blue-600">{{ count($data['condition_metrics']) }}</p>
        </div>
        <div class="bg-white rounded-lg p-4 shadow-sm border-t-4 border-green-500">
            <p class="text-gray-600 text-sm font-medium">Best Combinations</p>
            <p class="text-3xl font-bold text-green-600">{{ count($data['best_combinations']) }}</p>
        </div>
        <div class="bg-white rounded-lg p-4 shadow-sm border-t-4 border-purple-500">
            <p class="text-gray-600 text-sm font-medium">Symbols Analyzed</p>
            <p class="text-3xl font-bold text-purple-600">{{ count($data['symbol_heatmap']) }}</p>
        </div>
    </div>
</div>
