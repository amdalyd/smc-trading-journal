<div>
    <form wire:submit.prevent="submit" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <label for="symbol" class="block font-medium text-sm text-gray-700 mb-1">Symbol *</label>
                <input type="text" id="symbol" wire:model="symbol" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('symbol') border-red-500 @enderror">
                @error('symbol') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="asset_type" class="block font-medium text-sm text-gray-700 mb-1">Asset Type *</label>
                <select id="asset_type" wire:model="asset_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('asset_type') border-red-500 @enderror">
                    @foreach($assetTypes as $type)<option value="{{ $type->value }}">{{ $type->label() }}</option>@endforeach
                </select>
                @error('asset_type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="direction" class="block font-medium text-sm text-gray-700 mb-1">Direction *</label>
                <select id="direction" wire:model="direction" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('direction') border-red-500 @enderror">
                    @foreach($directions as $dir)<option value="{{ $dir->value }}">{{ $dir->label() }}</option>@endforeach
                </select>
                @error('direction') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="entry_price" class="block font-medium text-sm text-gray-700 mb-1">Entry Price *</label>
                <input type="number" id="entry_price" wire:model="entry_price" step="0.0001" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('entry_price') border-red-500 @enderror">
                @error('entry_price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="volume" class="block font-medium text-sm text-gray-700 mb-1">Volume *</label>
                <input type="number" id="volume" wire:model="volume" step="0.01" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('volume') border-red-500 @enderror">
                @error('volume') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="leverage" class="block font-medium text-sm text-gray-700 mb-1">Leverage</label>
                <select id="leverage" wire:model="leverage" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="1">1x</option><option value="2">2x</option><option value="5">5x</option><option value="10">10x</option><option value="20">20x</option><option value="50">50x</option><option value="100">100x</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div><label for="stop_loss" class="block font-medium text-sm text-gray-700 mb-1">Stop Loss</label><input type="number" id="stop_loss" wire:model="stop_loss" step="0.0001" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
            <div><label for="take_profit" class="block font-medium text-sm text-gray-700 mb-1">Take Profit</label><input type="number" id="take_profit" wire:model="take_profit" step="0.0001" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
            <div><label for="exit_price" class="block font-medium text-sm text-gray-700 mb-1">Exit Price</label><input type="number" id="exit_price" wire:model="exit_price" step="0.0001" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div><label for="entry_time" class="block font-medium text-sm text-gray-700 mb-1">Entry Time *</label><input type="datetime-local" id="entry_time" wire:model="entry_time" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('entry_time') border-red-500 @enderror">@error('entry_time') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror</div>
            <div><label for="exit_time" class="block font-medium text-sm text-gray-700 mb-1">Exit Time</label><input type="datetime-local" id="exit_time" wire:model="exit_time" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div><label for="status" class="block font-medium text-sm text-gray-700 mb-1">Status *</label><select id="status" wire:model="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('status') border-red-500 @enderror">@foreach($statuses as $status)<option value="{{ $status->value }}">{{ $status->label() }}</option>@endforeach</select>@error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror</div>
            <div><label for="timeframe" class="block font-medium text-sm text-gray-700 mb-1">Timeframe</label><input type="text" id="timeframe" wire:model="timeframe" placeholder="1H, 4H, 1D" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
            <div><label for="strategy" class="block font-medium text-sm text-gray-700 mb-1">Strategy</label><input type="text" id="strategy" wire:model="strategy" placeholder="SMC Scalping" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div><label for="broker" class="block font-medium text-sm text-gray-700 mb-1">Broker</label><input type="text" id="broker" wire:model="broker" placeholder="MetaTrader 5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></div>
        </div>
        <div><label for="notes" class="block font-medium text-sm text-gray-700 mb-1">Notes</label><textarea id="notes" wire:model="notes" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Add trade notes..."></textarea></div>
        <div>
            <label class="block font-medium text-sm text-gray-700 mb-1">Trade Charts</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                <input type="file" wire:model="images" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-500 mt-2">Upload charts (JPEG, PNG, WebP). Max 10MB.</p>
                @error('images.*') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            @if(!empty($images))
                <div class="mt-4"><h5 class="font-medium text-sm text-gray-700 mb-2">Preview:</h5>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($images as $index => $image)
                            <div class="relative">
                                <img src="{{ $image->temporaryUrl() }}" class="rounded-lg h-32 w-full object-cover">
                                <button type="button" wire:click="removeImage({{ $index }})" class="absolute top-2 right-2 bg-red-500 text-white rounded-full h-6 w-6 flex items-center justify-center text-xs">&times;</button>
                                <input type="text" wire:model="imageDescriptions.{{ $index }}" placeholder="Description" class="w-full mt-1 text-xs rounded-md border-gray-300">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <button type="button" wire:click="toggleForm" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-md font-medium hover:bg-gray-300">Cancel</button>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700">{{ $trade ? 'Update Trade' : 'Create Trade' }}</button>
        </div>
    </form>
</div>