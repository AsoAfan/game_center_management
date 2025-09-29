<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        Session Management
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Start and stop gaming sessions - Press F1-F11 for quick seat access
                    </p>
                </div>
                <div class="mt-4 flex md:mt-0 md:ml-4 space-x-2">
                    <button wire:click="refreshData" 
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Gaming Seats Grid -->
            <div class="mt-8">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Gaming Seats (Press F1-F11 for quick access)</h3>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($seats as $seat)
                        @php
                            $activeSession = $seat->sessions()->where('status', 'active')->first();
                        @endphp
                        <div class="bg-white  overflow-hidden shadow rounded-lg" wire:key="seat-{{ $seat->id }}">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-medium text-gray-900">{{ $seat->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $seat->console->name }}</p>
                                    </div>
                                    <div class="flex items-center">
                                        @if($activeSession)
                                            <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse mr-2"></div>
                                            <span class="text-sm font-medium text-red-600">Active</span>
                                        @else
                                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                            <span class="text-sm font-medium text-green-600">Available</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="text-right">
                                        <p class="text-2xl font-bold text-indigo-600">{{ number_format($seat->hourly_rate) }} IQD/hr</p>
                                    </div>
                                </div>

                                @if($activeSession)
                                    <!-- Active Session Info -->
                                    <div class="bg-red-50 border border-red-200 rounded-md p-3 mb-4">
                                        <div class="text-sm">
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="font-medium text-red-800">Game:</span>
                                                <span class="text-red-600">{{ $activeSession->game_name }}</span>
                                            </div>
                                            @if($activeSession->game && $activeSession->game_attribute_value)
                                                <div class="flex justify-between items-center mb-2">
                                                    <span class="font-medium text-red-800">{{ $activeSession->game->getPricingTypeLabel() }}:</span>
                                                    <span class="text-red-600">{{ $activeSession->game_attribute_value }} {{ $activeSession->game->getAttributeUnit() }}</span>
                                                </div>
                                                <div class="flex justify-between items-center mb-2">
                                                    <span class="font-medium text-red-800">Players:</span>
                                                    <div class="flex items-center space-x-1">
                                                        @if($activeSession->game->supports_multiplayer)
                                                            @for($i = 1; $i <= 4; $i++)
                                                                <button wire:click="updatePlayerCount({{ $activeSession->id }}, {{ $i }})" 
                                                                        class="w-8 h-8 rounded-full text-xs font-medium
                                                                        @if($activeSession->number_of_players == $i) bg-indigo-600 text-white
                                                                        @else bg-gray-200 text-gray-700 hover:bg-gray-300
                                                                        @endif">
                                                                    {{ $i }}
                                                                </button>
                                                            @endfor
                                                        @else
                                                            <span class="text-red-600">1 (Single Player)</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex justify-between items-center mb-2">
                                                    <span class="font-medium text-red-800">Game Price ({{ $activeSession->number_of_players }}x):</span>
                                                    <span class="text-red-600">{{ number_format($activeSession->calculateGamePrice()) }} IQD</span>
                                                </div>
                                                <div class="flex justify-between items-center mb-2">
                                                    <span class="font-medium text-red-800">Seat Price:</span>
                                                    <span class="text-red-600">{{ number_format($activeSession->calculateSeatPrice()) }} IQD</span>
                                                </div>
                                            @endif
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="font-medium text-red-800">Started:</span>
                                                <span class="text-red-600">{{ $activeSession->started_at->format('H:i:s') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="font-medium text-red-800">Duration:</span>
                                                <span class="text-red-600">{{ $activeSession->calculateDuration() }} min</span>
                                            </div>
                                            <div class="flex justify-between items-center border-t pt-2">
                                                <span class="font-bold text-red-800">Total:</span>
                                                <span class="font-bold text-red-600">{{ number_format($activeSession->calculateTotal()) }} IQD</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-2">
                                        <button wire:click="openEndModal({{ $activeSession->id }})" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Stop Session
                                        </button>
                                        <button wire:click="openPurchaseModal({{ $activeSession->id }})" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                            </svg>
                                            Add Purchase
                                        </button>
                                        <button wire:click="openEndWithPurchaseModal({{ $activeSession->id }})" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                            </svg>
                                            Stop + Purchase
                                        </button>
                                    </div>
                                @else
                                    <!-- Available Seat -->
                                    <button wire:click="openStartModal({{ $seat->id }})" 
                                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Start Session
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Sessions -->
            <div class="mt-12">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Recent Sessions</h3>
                <div class="bg-white shadow overflow-hidden sm:rounded-md">
                    <ul class="divide-y divide-gray-200">
                        @forelse($sessions as $session)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-indigo-300 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $session->seat->name }} - {{ $session->seat->console->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            Game: {{ $session->game_name ?? 'Not specified' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ number_format($session->total_amount ?? $session->calculateTotal()) }} IQD
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $session->calculateDuration() }} min
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($session->status === 'active') bg-green-100 text-green-800
                                        @elseif($session->status === 'completed') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($session->status) }}
                                    </span>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="px-4 py-4 sm:px-6">
                            <div class="text-center text-gray-500">No recent sessions</div>
                        </li>
                        @endforelse
                    </ul>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $sessions->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Auto-refresh every 30 seconds -->
    <div wire:poll.30s="loadDashboardData"></div>

    <!-- Start Session Modal -->
    @if($showStartModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Start New Session</h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <form wire:submit.prevent="startSession">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Seat</label>
                                <select wire:model="seat_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Seat</option>
                                    @foreach($seats->where('status', 'available') as $seat)
                                        <option value="{{ $seat->id }}">{{ $seat->name }} - {{ $seat->console->name }} ({{ number_format($seat->hourly_rate) }} IQD/hr)</option>
                                    @endforeach
                                </select>
                                @error('seat_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Game</label>
                                <select wire:model="game_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Game</option>
                                    @if($seat_id)
                                        @php
                                            $availableGames = $this->getAvailableGamesForSeat($seat_id);
                                        @endphp
                                        @foreach($availableGames as $game)
                                            <option value="{{ $game->id }}">{{ $game->name }} ({{ ucfirst($game->category) }})</option>
                                        @endforeach
                                        @if($availableGames->isEmpty())
                                            <option disabled>No games available for this seat</option>
                                        @endif
                                    @else
                                        <option disabled>Please select a seat first</option>
                                    @endif
                                </select>
                                @error('game_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            @if($game_id)
                                @php
                                    $selectedGame = $games->firstWhere('id', $game_id);
                                @endphp
                                @if($selectedGame)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">{{ $selectedGame->getPricingTypeLabel() }}</label>
                                        <select wire:model="game_attribute_value" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="">Select {{ $selectedGame->getPricingTypeLabel() }}</option>
                                            @foreach($selectedGame->pricing_tiers as $tier)
                                                <option value="{{ $tier['attribute_value'] }}">{{ $tier['attribute_value'] }} {{ $selectedGame->getAttributeUnit() }} - {{ number_format($tier['price']) }} IQD</option>
                                            @endforeach
                                        </select>
                                        @error('game_attribute_value') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Game Name (Custom)</label>
                                <input type="text" wire:model="game_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter custom game name...">
                                @error('game_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                                <textarea wire:model="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Any special notes for this session..."></textarea>
                                @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                                Start Session
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- End Session Modal -->
    @if($showEndModal && $selectedSession)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">End Session</h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-md">
                            <h4 class="font-medium text-gray-900">Session Details</h4>
                            <div class="mt-2 space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Seat:</span>
                                    <span class="font-medium">{{ $selectedSession->seat->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Console:</span>
                                    <span class="font-medium">{{ $selectedSession->seat->console->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Game:</span>
                                    <span class="font-medium">{{ $selectedSession->game_name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Started:</span>
                                    <span class="font-medium">{{ $selectedSession->started_at->format('H:i:s') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Duration:</span>
                                    <span class="font-medium">{{ $selectedSession->calculateDuration() }} minutes</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Rate:</span>
                                    <span class="font-medium">{{ number_format($selectedSession->hourly_rate) }} IQD/hr</span>
                                </div>
                                <div class="flex justify-between border-t pt-2">
                                    <span class="text-gray-900 font-semibold">Total Amount:</span>
                                    <span class="font-bold text-lg text-green-600">{{ number_format($selectedSession->calculateTotal()) }} IQD</span>
                                </div>
                            </div>
                        </div>
                        
                        @if($selectedSession->notes)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Session Notes</label>
                                <p class="mt-1 text-sm text-gray-600">{{ $selectedSession->notes }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button wire:click="endSession" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                            End Session & Collect Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Add Purchase Modal -->
    @if($showPurchaseModal && $selectedSession)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Add Purchase to Session</h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mb-4 bg-gray-50 p-3 rounded-md">
                        <h4 class="font-medium text-gray-900">Session Details</h4>
                        <div class="mt-1 text-sm text-gray-600">
                            <div>{{ $selectedSession->seat->name }} - {{ $selectedSession->game_name }}</div>
                            <div>Duration: {{ $selectedSession->calculateDuration() }} min</div>
                            <div>Current Total: {{ number_format($selectedSession->calculateTotal()) }} IQD</div>
                        </div>
                    </div>
                    
                    <form wire:submit.prevent="addPurchaseToSession">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product</label>
                                <select wire:model="purchase_product_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD (Stock: {{ $product->stock_quantity }})</option>
                                    @endforeach
                                </select>
                                @error('purchase_product_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" wire:model="purchase_quantity" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('purchase_quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                                <textarea wire:model="purchase_notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Any special notes..."></textarea>
                                @error('purchase_notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                Add Purchase
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- End Session with Purchase Modal -->
    @if($showEndWithPurchaseModal && $selectedSession)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">End Session with Purchase</h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mb-4 bg-gray-50 p-3 rounded-md">
                        <h4 class="font-medium text-gray-900">Session Details</h4>
                        <div class="mt-1 text-sm text-gray-600">
                            <div>{{ $selectedSession->seat->name }} - {{ $selectedSession->game_name }}</div>
                            <div>Duration: {{ $selectedSession->calculateDuration() }} min</div>
                            <div>Session Total: {{ number_format($selectedSession->calculateTotal()) }} IQD</div>
                        </div>
                    </div>
                    
                    <form wire:submit.prevent="endSessionWithPurchase">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product</label>
                                <select wire:model="purchase_product_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} IQD (Stock: {{ $product->stock_quantity }})</option>
                                    @endforeach
                                </select>
                                @error('purchase_product_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" wire:model="purchase_quantity" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('purchase_quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                                <textarea wire:model="purchase_notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Any special notes..."></textarea>
                                @error('purchase_notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700">
                                End Session & Add Purchase
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Keyboard Shortcuts Script -->
    <script>
        document.addEventListener('keydown', function(e) {
            // F1-F11 keys for quick seat access
            if (e.key >= 'F1' && e.key <= 'F11') {
                e.preventDefault();
                const seatNumber = e.key.replace('F', '');
                const seatElement = document.querySelector(`[wire\\:click*="openStartModal"][wire\\:click*="${seatNumber}"]`);
                if (seatElement) {
                    seatElement.click();
                }
            }
            
            // Escape key to close modals
            if (e.key === 'Escape') {
                const closeButtons = document.querySelectorAll('[wire\\:click="closeModals"]');
                closeButtons.forEach(button => {
                    if (button.offsetParent !== null) { // Check if visible
                        button.click();
                    }
                });
            }
        });
    </script>
</div>