<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🎯 Trading Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Quick Navigation Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <a href="{{ route('trades.index') }}" class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg p-6 hover:shadow-lg transition transform hover:scale-105">
                    <div class="text-3xl mb-2">💼</div>
                    <h3 class="font-bold text-gray-800">Trades</h3>
                    <p class="text-sm text-gray-600 mt-2">Manage your trades</p>
                </a>

                <a href="{{ route('high-probability') }}" class="bg-gradient-to-br from-yellow-50 to-yellow-100 border-2 border-yellow-200 rounded-lg p-6 hover:shadow-lg transition transform hover:scale-105">
                    <div class="text-3xl mb-2">⚡</div>
                    <h3 class="font-bold text-gray-800">High Probability</h3>
                    <p class="text-sm text-gray-600 mt-2">Best performing setups</p>
                </a>

                <a href="{{ route('analytics.smc-statistics') }}" class="bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-lg p-6 hover:shadow-lg transition transform hover:scale-105">
                    <div class="text-3xl mb-2">📈</div>
                    <h3 class="font-bold text-gray-800">SMC Statistics</h3>
                    <p class="text-sm text-gray-600 mt-2">Condition analysis</p>
                </a>

                <a href="{{ route('analytics.decision-assistant') }}" class="bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-200 rounded-lg p-6 hover:shadow-lg transition transform hover:scale-105">
                    <div class="text-3xl mb-2">🎯</div>
                    <h3 class="font-bold text-gray-800">Decision Assistant</h3>
                    <p class="text-sm text-gray-600 mt-2">Smart recommendations</p>
                </a>
            </div>

            <!-- Stats from Dashboard -->
            <div class="mb-8">
                <livewire:dashboard-stats />
            </div>

            <!-- Recent Trades -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Recent Trades</h3>
                        <a href="{{ route('trades.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All →</a>
                    </div>
                    <livewire:trade-list :perPage="5" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>