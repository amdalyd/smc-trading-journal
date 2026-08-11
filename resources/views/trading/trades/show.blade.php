<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $trade->symbol }} - Trade Details</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row justify-between items-start">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $trade->symbol }} <span class="text-{{ $trade->direction->color() }}-600 ml-2">{{ $trade->direction->label() }}</span></h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $trade->asset_type->label() }} | {{ $trade->timeframe }} | {{ $trade->strategy }}</p>
                        </div>
                        <div class="flex space-x-4 mt-4 md:mt-0">
                            <span class="px-3 py-1 rounded-full text-xs font-medium @if($trade->status === \App\Modules\Trading\Enums\TradeStatus::OPEN) bg-blue-100 text-blue-800 @elseif($trade->status === \App\Modules\Trading\Enums\TradeStatus::CLOSED) bg-gray-100 text-gray-800 @elseif($trade->status === \App\Modules\Trading\Enums\TradeStatus::CANCELLED) bg-red-100 text-red-800 @else bg-yellow-100 text-yellow-800 @endif">{{ $trade->status->label() }}</span>
                            @if($trade->is_profitable)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">+{{ number_format($trade->profit_loss_percentage, 2) }}%</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">{{ number_format($trade->profit_loss_percentage, 2) }}%</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-4 mt-6">
                        <a href="{{ route('trades.edit', $trade) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">Edit</a>
                        @if($trade->status === \App\Modules\Trading\Enums\TradeStatus::OPEN)
                            <form action="{{ route('trades.close', $trade) }}" method="POST">@csrf <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">Close Trade</button></form>
                        @endif
                        <form action="{{ route('trades.destroy', $trade) }}" method="POST" onsubmit="return confirm('Are you sure?')">@csrf @method('DELETE') <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">Delete</button></form>
                        <a href="{{ route('trades.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Back</a>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6"><h4 class="text-lg font-semibold text-gray-900 mb-4">Trade Information</h4>
                    <dl class="space-y-4">
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Entry Price</dt><dd class="text-sm text-gray-900">{{ number_format($trade->entry_price, 8) }}</dd></div>
                        @if($trade->exit_price)<div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Exit Price</dt><dd class="text-sm text-gray-900">{{ number_format($trade->exit_price, 8) }}</dd></div>@endif
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Volume</dt><dd class="text-sm text-gray-900">{{ $trade->volume }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Leverage</dt><dd class="text-sm text-gray-900">{{ $trade->leverage }}x</dd></div>
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Entry Time</dt><dd class="text-sm text-gray-900">{{ $trade->entry_time?->format('M d, Y H:i') }}</dd></div>
                        @if($trade->exit_time)<div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Exit Time</dt><dd class="text-sm text-gray-900">{{ $trade->exit_time?->format('M d, Y H:i') }}</dd></div>@endif
                    </dl>
                </div></div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6"><h4 class="text-lg font-semibold text-gray-900 mb-4">Risk Management</h4>
                    <dl class="space-y-4">
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Stop Loss</dt><dd class="text-sm text-gray-900">{{ $trade->stop_loss ? number_format($trade->stop_loss, 8) : 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Take Profit</dt><dd class="text-sm text-gray-900">{{ $trade->take_profit ? number_format($trade->take_profit, 8) : 'N/A' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Risk:Reward</dt><dd class="text-sm text-gray-900">{{ number_format($trade->risk_reward_ratio, 2) }}:1</dd></div>
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">Broker</dt><dd class="text-sm text-gray-900">{{ $trade->broker ?? 'N/A' }}</dd></div>
                    </dl>
                </div></div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6"><h4 class="text-lg font-semibold text-gray-900 mb-4">Performance</h4>
                    <dl class="space-y-4">
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">P&L</dt><dd class="text-sm text-gray-900 @if($trade->is_profitable) text-green-600 @else text-red-600 @endif">{{ $trade->is_profitable ? '+' : '' }}{{ number_format($trade->profit_loss, 2) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-sm font-medium text-gray-500">P&L %</dt><dd class="text-sm text-gray-900 @if($trade->is_profitable) text-green-600 @else text-red-600 @endif">{{ $trade->is_profitable ? '+' : '' }}{{ number_format($trade->profit_loss_percentage, 2) }}%</dd></div>
                    </dl>
                </div></div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6"><div class="p-6"><h4 class="text-lg font-semibold text-gray-900 mb-4">SMC Analysis</h4><livewire:smc-analysis-display :trade="$trade" /></div></div>
            @if($trade->notes)<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6"><div class="p-6"><h4 class="text-lg font-semibold text-gray-900 mb-4">Notes</h4><div class="prose max-w-none text-gray-700">{{ $trade->notes }}</div></div></div>@endif
            @if($trade->tradeImages->count() > 0)<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"><div class="p-6"><h4 class="text-lg font-semibold text-gray-900 mb-4">Trade Charts</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($trade->tradeImages as $image)
                        <div class="relative group">
                            <img src="{{ $image->url }}" alt="{{ $image->description ?? 'Trade chart' }}" class="rounded-lg shadow-md w-full h-64 object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-end p-4"><p class="text-white text-sm">{{ $image->description ?? 'Trade chart' }}</p></div>
                        </div>
                    @endforeach
                </div>
            </div></div>@endif
        </div>
    </div>
</x-app-layout>