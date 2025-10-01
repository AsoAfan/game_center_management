<!-- Start Session Modal -->
<style>
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
</style>

@if($showStartModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 dark:bg-black dark:bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl transform transition-all h-[700px] flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Start New Session</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Begin a gaming session</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6">
                <form id="start-session-form" wire:submit.prevent="startSession">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Which TV?</label>
                            <select wire:model="seat_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">Choose a TV...</option>
                                @foreach($seats->where('status', 'available') as $seat)
                                    <option value="{{ $seat->id }}">{{ $seat->name }} ({{ $seat->getSeatTypeLabel() }})</option>
                                @endforeach
                            </select>
                            @error('seat_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">What game?</label>
                            <select wire:model.live="game_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">Choose a game...</option>
                                @foreach($games as $game)
                                    <option value="{{ $game->id }}">{{ $game->name }}</option>
                                @endforeach
                            </select>
                            @error('game_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>

                        @if($game_id)
                            @php
                                $selectedGame = $games->find($game_id);
                            @endphp
                            @if($selectedGame && $selectedGame->pricing_tiers)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Choose option:
                                    </label>
                                    <div class="grid grid-cols-2 gap-3">
                                        @foreach($selectedGame->pricing_tiers as $tier)
                                            <button type="button" wire:click="selectGameAttribute({{ $tier['attribute_value'] }})" class="p-4 border-2 rounded-xl transition-all duration-200 hover:scale-105 {{ $game_attribute_value == $tier['attribute_value'] ? 'bg-green-100 dark:bg-green-800 border-green-500 dark:border-green-400 shadow-lg' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 hover:border-green-300 dark:hover:border-green-500' }}">
                                                <div class="text-center">
                                                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2 mx-auto {{ $game_attribute_value == $tier['attribute_value'] ? 'bg-green-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                                                        <span class="text-lg font-bold">{{ $tier['attribute_value'] }}</span>
                                                    </div>
                                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $tier['description'] ?? $tier['attribute_value'] }}</div>
                                                    <div class="text-xs font-bold text-green-600 dark:text-green-400 mt-1">{{ number_format($tier['price']) }} IQD</div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                    @error('game_attribute_value') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $message }}
                                    </span> @enderror
                                </div>
                            @endif
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes (optional)</label>
                            <textarea wire:model="notes" rows="2" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400" placeholder="Any notes..."></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 dark:bg-gray-700 rounded-b-2xl">
                <button type="button" wire:click="closeModals" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </button>
                <button type="submit" form="start-session-form" class="px-6 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-medium rounded-xl hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Start Session
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif

<!-- End Session Modal -->
@if($showEndModal && $selectedSession)
    <div class="fixed inset-0 bg-black bg-opacity-50 dark:bg-black dark:bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-2xl transform transition-all h-[800px] flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-100 dark:bg-red-900/20 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">End Session</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Complete the gaming session</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="space-y-6">
                    <!-- Session Summary Card -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 p-6 rounded-xl border border-gray-200 dark:border-gray-600">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Session Summary
                        </h4>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 dark:text-gray-400">Seat:</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->seat->name }} ({{ $selectedSession->seat->getSeatTypeLabel() }})</span>
                            </div>
                            @if($selectedSession->game && $selectedSession->game_attribute_value)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 dark:text-gray-400">Game:</span>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->game_name }} ({{ $selectedSession->game_attribute_value }})</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 dark:text-gray-400">Players:</span>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->number_of_players }} Player{{ $selectedSession->number_of_players > 1 ? 's' : '' }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                                <span class="text-gray-600 dark:text-gray-400 font-semibold">Duration:</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->calculateDuration() }} minutes</span>
                            </div>
                            <div class="flex justify-between items-center border-t-2 border-green-200 dark:border-green-600 pt-2">
                                <span class="text-gray-900 dark:text-white font-bold text-lg">Total Price:</span>
                                <span class="font-bold text-green-600 dark:text-green-400 text-lg">{{ number_format($selectedSession->calculateTotal()) }} IQD</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Player Count Selection -->
                    @if($selectedSession->game && $selectedSession->game->supports_multiplayer)
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-6">
                            <h4 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-4">
                                How many players?
                            </h4>
                            
                            <div class="grid grid-cols-4 gap-3">
                                @for($i = 1; $i <= 4; $i++)
                                    <button type="button" wire:click="selectPlayerCount({{ $i }})" class="p-4 border-2 rounded-xl transition-all duration-200 hover:scale-105 {{ $number_of_players == $i ? 'bg-blue-100 dark:bg-blue-800 border-blue-500 dark:border-blue-400 shadow-lg' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 hover:border-blue-300 dark:hover:border-blue-500' }}">
                                        <div class="text-center">
                                            <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2 mx-auto {{ $number_of_players == $i ? 'bg-blue-500 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }}">
                                                <span class="text-lg font-bold">{{ $i }}</span>
                                            </div>
                                            <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                                @if($i == 1)
                                                    Single
                                                @else
                                                    {{ $i }} Players
                                                @endif
                                            </div>
                                        </div>
                                    </button>
                                @endfor
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 dark:bg-gray-700 rounded-b-2xl">
                <button type="button" wire:click="closeModals" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </button>
                <button wire:click="endSession" class="px-6 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-medium rounded-xl hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        End Session
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif
<!-- Add Purchase Modal -->
@if($showPurchaseModal && $selectedSession)
    <div class="fixed inset-0 bg-black bg-opacity-50 dark:bg-black dark:bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl transform transition-all h-[600px] flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Add Purchase</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Add product to session</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Session Details -->
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-xl mb-6">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-2">Session Details</h4>
                    <div class="text-sm text-gray-600 dark:text-gray-400">
                        <div>{{ $selectedSession->seat->name }} - {{ $selectedSession->game_name }}</div>
                        <div>Duration: {{ $selectedSession->calculateDuration() }} min</div>
                        <div>Current Total: {{ number_format($selectedSession->calculateTotal()) }} IQD</div>
                    </div>
                </div>

                <form id="add-purchase-form" wire:submit.prevent="addPurchaseToSession">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Product</label>
                            <select wire:model="purchase_product_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">Choose a product...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD (Stock: {{ $product->stock_quantity }})</option>
                                @endforeach
                            </select>
                            @error('purchase_product_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quantity</label>
                            <input type="number" wire:model="purchase_quantity" min="1" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Enter quantity...">
                            @error('purchase_quantity') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes (Optional)</label>
                            <textarea wire:model="purchase_notes" rows="3" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400" placeholder="Any special notes..."></textarea>
                            @error('purchase_notes') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 dark:bg-gray-700 rounded-b-2xl">
                <button type="button" wire:click="closeModals" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </button>
                <button type="submit" form="add-purchase-form" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-medium rounded-xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Purchase
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif

<!-- End Session with Purchase Modal -->
@if($showEndWithPurchaseModal && $selectedSession)
    <div class="fixed inset-0 bg-black bg-opacity-50 dark:bg-black dark:bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl transform transition-all h-[600px] flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/20 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">End Session with Purchase</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Complete session and add purchase</p>
                    </div>
                </div>
                <button wire:click="closeModals" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Session Details -->
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-xl mb-6">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-3">Session Summary</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">TV:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->seat->name }} ({{ $selectedSession->seat->getSeatTypeLabel() }})</span>
                        </div>
                        @if($selectedSession->game && $selectedSession->game_attribute_value)
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Game:</span>
                                <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->game_name }} ({{ $selectedSession->game_attribute_value }})</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Players:</span>
                                <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->number_of_players }} Player{{ $selectedSession->number_of_players > 1 ? 's' : '' }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-gray-300 dark:border-gray-600 pt-2">
                            <span class="text-gray-600 dark:text-gray-400 font-semibold">Time:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $selectedSession->calculateDuration() }} min</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-300 dark:border-gray-600 pt-2">
                            <span class="text-gray-900 dark:text-white font-bold">Total:</span>
                            <span class="text-green-600 dark:text-green-400 font-bold">{{ number_format($selectedSession->calculateTotal()) }} IQD</span>
                        </div>
                    </div>
                </div>

                <form id="end-with-purchase-form" wire:submit.prevent="endSessionWithPurchase">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">What to buy?</label>
                            <select wire:model="purchase_product_id" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">Choose a product...</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD</option>
                                @endforeach
                            </select>
                            @error('purchase_product_id') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">How many?</label>
                            <input type="number" wire:model="purchase_quantity" min="1" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors bg-white dark:bg-gray-700 text-gray-900 dark:text-white" placeholder="Enter quantity...">
                            @error('purchase_quantity') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes (Optional)</label>
                            <textarea wire:model="purchase_notes" rows="3" class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors resize-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400" placeholder="Any special notes..."></textarea>
                            @error('purchase_notes') <span class="text-red-500 dark:text-red-400 text-sm mt-1 flex items-center relative z-10">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </span> @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 bg-gray-50 dark:bg-gray-700 rounded-b-2xl">
                <button type="button" wire:click="closeModals" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </button>
                <button type="submit" form="end-with-purchase-form" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white text-sm font-medium rounded-xl hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        End Session & Add Purchase
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif
