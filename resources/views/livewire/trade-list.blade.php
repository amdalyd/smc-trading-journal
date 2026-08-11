<div>
    <div class="bg-gray-50 rounded-lg p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div><label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label><select id="status" wire:model.lazy="filters.status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"><option value="">All</option>@foreach(\App\Modules\Trading\Enums\TradeStatus::cases() as $status)<option value="{{ $status->value }}">{{ $status->label() }}</option>@endforeach</select></div>
            <div><label for="direction" class="block text-sm font-medium text-gray-700 mb-1">Direction</label><select id="direction" wire:model.lazy="filters.direction" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"><option value="">All</option>@foreach(\App\Modules\Trading\Enums\TradeDirection::cases() as $direction)<option value="{{ $direction->value }}">{{ $direction->label() }}</option>@endforeach</select></div>
            <div><label for="asset_type" class="block text-sm font-medium text-gray-700 mb-1">Asset Type</label><select id="asset_type" wire:model.lazy="filters.asset_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"><option value="">All</option>@foreach(\App\Modules\Trading\Enums\AssetType::cases() as $type)<option value="{{ $type->value }}">{{ $type->label() }}</option>@endforeach</select></div>
            <div><label for="symbol" class="block text-sm font-medium text-gray-700 mb-1">Symbol</label><input type="text" id="symbol" wire:model.lazy="filters.symbol" placeholder="Search..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div><label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label><input type="date" id="start_date" wire:model.lazy="filters.start_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
            <div><label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date</label><input type="date" id="end_date" wire:model.lazy="filters.end_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
        </div>
        <div class="flex justify-between items-center mt-4"><button wire:click="resetFilters" class="text-sm text-gray-600 hover:text-gray-900 underline">Reset</button><div><label class="text-sm font-medium text-gray-700 mr-2">Per Page:</label><select wire:model.lazy="perPage" class="rounded-md border-gray-300 shadow-sm"><option value="10">10</option><option value="20">20</option><option value="50">50</option><option value="100">100</option></select></div></div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg p-4 shadow-sm"><dt class="text-sm font-medium text-gray-500">Total</dt><dd class="text-2xl font-bold text-gray-900">{{ $stats['total_trades'] }}</dd></div>
        <div class="bg-white rounded-lg p-4 shadow-sm"><dt class="text-sm font-medium text-gray-500">Profitable</dt><dd class="text-2xl font-bold text-green-600">{{ $stats['profitable_trades'] }}</dd></div>
        <div class="bg-white rounded-lg p-4 shadow-sm"><dt class="text-sm font-medium text-gray-500">Win Rate</dt><dd class="text-2xl font-bold text-blue-600">{{ $stats['win_rate'] }}%</dd></div>
        <div class="bg-white rounded-lg p-4 shadow-sm"><dt class="text-sm font-medium text-gray-500">P&L</dt><dd class="text-2xl font-bold @if($stats['total_profit'] >= 0) text-green-600 @else text-red-600 @endif">{{ number_format($stats['total_profit'], 2) }}</dd></div>
    </div>
    <div class="overflow-x-auto bg-white rounded-lg shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('entry_time')">Date @if($sortField === 'entry_time')@if($sortDirection === 'asc')<svg class="inline h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor"><path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"/></svg>@else<svg class="inline h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>@endif@endif</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Symbol</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dir</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entry</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">P&L%</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SMC</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($trades as $trade)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $trade->entry_time?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $trade->symbol }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $trade->asset_type->label() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 rounded-full text-xs font-medium @if($trade->direction === \App\Modules\Trading\Enums\TradeDirection::LONG) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">{{ $trade->direction->label() }}</span></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ number_format($trade->entry_price, 4) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $trade->exit_price ? number_format($trade->exit_price, 4) : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm @if($trade->is_profitable) text-green-600 @else text-red-600 @endif">{{ $trade->is_profitable ? '+' : '' }}{{ number_format($trade->profit_loss_percentage, 2) }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">@if($trade->smcAnalysis)<div class="flex items-center"><span class="text-sm font-medium">{{ $trade->smcAnalysis->validation_score }}%</span>@if($trade->smcAnalysis->all_conditions_met)<svg class="ml-1 h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>@endif</div>@else<span class="text-xs text-gray-500">Analyzing...</span>@endif</td>
                        <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 rounded-full text-xs font-medium @if($trade->status === \App\Modules\Trading\Enums\TradeStatus::OPEN) bg-blue-100 text-blue-800 @elseif($trade->status === \App\Modules\Trading\Enums\TradeStatus::CLOSED) bg-gray-100 text-gray-800 @elseif($trade->status === \App\Modules\Trading\Enums\TradeStatus::CANCELLED) bg-red-100 text-red-800 @else bg-yellow-100 text-yellow-800 @endif">{{ $trade->status->label() }}</span></td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('trades.show', $trade) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                            <a href="{{ route('trades.edit', $trade) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-6 py-4 text-center text-sm text-gray-500">No trades found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $trades->links() }}</div>