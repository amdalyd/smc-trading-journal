<div class="p-6 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Reanalyze All Trades</h3>
        <span class="text-sm text-gray-500">Deterministic SMC Analysis</span>
    </div>

    <p class="text-gray-600 mb-4">
        Trigger a complete reanalysis of all trades using the latest deterministic SMC rules. This will recalculate all conditions based on your trade history and update the analysis results.
    </p>

    @if ($showConfirm)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
            <p class="text-sm text-yellow-800 font-medium mb-4">
                ⚠️ This will reanalyze all your trades. This operation may take a few minutes depending on the number of trades.
            </p>
            <div class="flex gap-3">
                <form action="{{ route('smc.reanalyze-all') }}" method="POST" class="flex-1">
                    @csrf
                    <button 
                        type="submit"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
                    >
                        Confirm & Reanalyze
                    </button>
                </form>
                <button 
                    type="button"
                    wire:click="toggleConfirm"
                    class="flex-1 px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition font-medium"
                >
                    Cancel
                </button>
            </div>
        </div>
    @else
        <button 
            type="button"
            wire:click="toggleConfirm"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
        >
            Reanalyze All Trades
        </button>
    @endif
</div>
