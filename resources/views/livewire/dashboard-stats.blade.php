<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Total Trades -->
    <div class="bg-white rounded-lg p-6 shadow-sm">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-lg">
                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Trades</p>
                <p class="text-2xl font-bold text-gray-900">{{ $data['total_trades'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Profitable Trades -->
    <div class="bg-white rounded-lg p-6 shadow-sm">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-lg">
                <svg class="h-6 w-6 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Profitable</p>
                <p class="text-2xl font-bold text-green-600">{{ $data['profitable_trades'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Win Rate -->
    <div class="bg-white rounded-lg p-6 shadow-sm">
        <div class="flex items-center">
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg class="h-6 w-6 text-purple-600" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M2.166 4.999A11.954 11.954 0 0010 18.5c5.05 0 9.255-3.438 10.473-8.013A1 1 0 0018.997 9H11.999a1 1 0 00-1 1v3a1 1 0 002 0V9a1 1 0 00-1-1H4.999a1 1 0 00-.832.448l-2.828 2.828a1 1 0 000 1.414l2.828 2.828A1 1 0 004.999 15H9a1 1 0 000-2H4.999a1 1 0 00-.832-.448l-1.414-1.414A1 1 0 002.166 9H2a1 1 0 00-1 1v1a1 1 0 001 1h.166a11.954 11.954 0 008.49 6.501c.356-.214.727-.413 1.108-.602A1 1 0 0016 15.5c0 .55-.45 1-1 1h-1a1 1 0 00-1 1v.5a1 1 0 001 1h1a1 1 0 001-1v-.5a1 1 0 00-1-1H8.999a1 1 0 00-1 1v.5a1 1 0 001 1h1a1 1 0 001-1v-.5A11.954 11.954 0 002.166 5V4.999z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Win Rate</p>
                <p class="text-2xl font-bold text-purple-600">{{ $data['win_rate'] ?? 0 }}%</p>
            </div>
        </div>
    </div>

    <!-- Total P&L -->
    <div class="bg-white rounded-lg p-6 shadow-sm">
        <div class="flex items-center">
            <div class="bg-{{ ($data['total_profit'] ?? 0) >= 0 ? 'green' : 'red' }}-100 p-3 rounded-lg">
                <svg class="h-6 w-6 text-{{ ($data['total_profit'] ?? 0) >= 0 ? 'green' : 'red' }}-600" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 104 0 2 2 0 00-4 0zm8-2a2 2 0 10-4 0 2 2 0 004 0z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total P&L</p>
                <p class="text-2xl font-bold @if(($data['total_profit'] ?? 0) >= 0) text-green-600 @else text-red-600 @endif">
                    {{ number_format($data['total_profit'] ?? 0, 2) }}
                </p>
            </div>
        </div>
    </div>
</div>