<div class="border rounded-lg p-6">
    <div class="flex flex-col md:flex-row justify-between items-start mb-6">
        <div><h4 class="text-lg font-semibold text-gray-900">SMC Validation Score</h4><p class="text-sm text-gray-600">Smart Money Concepts Analysis</p></div>
        <div class="text-center">
            <div class="relative inline-block">
                <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-full @if($analysis->validation_score >= 80) bg-green-500 @elseif($analysis->validation_score >= 60) bg-yellow-500 @elseif($analysis->validation_score >= 40) bg-orange-500 @else bg-red-500 @endif flex items-center justify-center">
                        <span class="text-2xl font-bold text-white">{{ $analysis->validation_score ?? 0 }}%</span>
                    </div>
                </div>
                <div class="mt-2 text-sm font-medium @if($analysis->validation_score >= 80) text-green-600 @elseif($analysis->validation_score >= 60) text-yellow-600 @elseif($analysis->validation_score >= 40) text-orange-600 @else text-red-600 @endif">
                    @if($analysis->validation_score >= 80) High Probability @elseif($analysis->validation_score >= 60) Moderate Probability @elseif($analysis->validation_score >= 40) Low Probability @else Avoid @endif
                </div>
            </div>
        </div>
    </div>
    @if($analysis->all_conditions_met)
        <div class="mb-6 p-4 bg-green-50 rounded-lg border border-green-200">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-500 mr-2" viewBox="0 0 20 20" fill="currentColor"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                <p class="text-green-700 font-medium">All 5 SMC conditions are met! High probability setup.</p>
            </div>
        </div>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        @foreach(\App\Modules\SMC\Enums\SMCCondition::all() as $condition)
            <div class="border rounded-lg p-4 @if($analysis->{'has_'.$condition->value}) bg-green-50 border-green-200 @else bg-gray-50 border-gray-200 @endif">
                <div class="flex items-center justify-between mb-2">
                    <h5 class="font-medium text-sm text-gray-900">{{ $condition->label() }}</h5>
                    @if($analysis->{'has_'.$condition->value})
                        <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                    @else
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
                    @endif
                </div>
                <p class="text-xs text-gray-600 mb-2">{{ $condition->description() }}</p>
            </div>
        @endforeach
    </div>
    @if($analysis->analysis_notes)
        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200"><p class="text-sm text-blue-700">{{ $analysis->analysis_notes }}</p></div>
    @endif
    <div class="flex justify-end space-x-4 mt-6">
        <button wire:click="reanalyze" class="text-sm text-green-600 hover:text-green-900">Re-analyze</button>
    </div>
</div>