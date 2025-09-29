<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        Game Management
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Manage games and their pricing tiers
                    </p>
                </div>
                <div class="mt-4 flex md:mt-0 md:ml-4 space-x-2">
                    <button wire:click="openCreateModal" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Game
                    </button>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Search Games</label>
                    <input type="text" wire:model.live="search" 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Search by name or category...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Filter by Category</label>
                    <select wire:model.live="filterCategory" 
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Games Grid -->
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($games as $game)
                    <div class="bg-white overflow-hidden shadow rounded-lg" wire:key="game-{{ $game->id }}">
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-medium text-gray-900 truncate">{{ $game->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ ucfirst($game->category) }}</p>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($game->is_active) bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ $game->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="text-sm text-gray-600">
                                    <div class="font-medium">{{ $game->getPricingTypeLabel() }}</div>
                                    @if($game->supports_multiplayer)
                                        <div class="text-xs text-blue-600 mb-2">✓ Multiplayer (1-4 players)</div>
                                    @else
                                        <div class="text-xs text-gray-500 mb-2">Single Player Only</div>
                                    @endif
                                    <div class="mt-1">
                                        @foreach($game->pricing_tiers as $tier)
                                            <div class="flex justify-between">
                                                <span>{{ $tier['attribute_value'] }} {{ $game->getAttributeUnit() }}:</span>
                                                <span class="font-medium">{{ number_format($tier['price']) }} IQD</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <button wire:click="openEditModal({{ $game->id }})" 
                                        class="flex-1 inline-flex justify-center items-center px-3 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Edit
                                </button>
                                <button wire:click="openAvailabilityModal({{ $game->id }})" 
                                        class="flex-1 inline-flex justify-center items-center px-3 py-1 border border-blue-300 shadow-sm text-xs font-medium rounded text-blue-700 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Availability
                                </button>
                                <button wire:click="toggleGameStatus({{ $game->id }})" 
                                        class="flex-1 inline-flex justify-center items-center px-3 py-1 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ $game->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $games->links() }}
            </div>
        </div>
    </div>

    <!-- Create Game Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Create New Game</h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <form wire:submit.prevent="createGame">
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Game Name</label>
                                    <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category</label>
                                    <select wire:model="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Select Category</option>
                                        <option value="sports">Sports</option>
                                        <option value="shooter">Shooter</option>
                                        <option value="battle_royale">Battle Royale</option>
                                        <option value="action">Action</option>
                                        <option value="sandbox">Sandbox</option>
                                        <option value="racing">Racing</option>
                                    </select>
                                    @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pricing Type</label>
                                <select wire:model="pricing_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Pricing Type</option>
                                    <option value="halftime">Half Time (minutes)</option>
                                    <option value="gametime">Game Time (minutes)</option>
                                    <option value="rounds">Rounds</option>
                                    <option value="matches">Matches</option>
                                    <option value="default">Time (minutes)</option>
                                </select>
                                @error('pricing_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" wire:model="supports_multiplayer" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Supports Multiplayer (1-4 players per seat)
                                </label>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Game description..."></textarea>
                                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <!-- Pricing Tiers -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pricing Tiers</label>
                                <div class="mt-2 space-y-2">
                                    @foreach($pricing_tiers as $index => $tier)
                                        <div class="flex items-center space-x-2">
                                            <input type="number" wire:model="pricing_tiers.{{ $index }}.attribute_value" min="1" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Value">
                                            <span class="text-sm text-gray-500">
                                                @if($pricing_type)
                                                    {{ match($pricing_type) {
                                                        'halftime' => 'minutes',
                                                        'gametime' => 'minutes', 
                                                        'rounds' => 'rounds',
                                                        'matches' => 'matches',
                                                        default => 'units'
                                                    } }}
                                                @else
                                                    units
                                                @endif
                                            </span>
                                            <input type="number" wire:model="pricing_tiers.{{ $index }}.price" step="0.01" min="0" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Price">
                                            <span class="text-sm text-gray-500">IQD</span>
                                            <button type="button" wire:click="removePricingTier({{ $index }})" class="text-red-600 hover:text-red-800">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- Add New Tier -->
                                <div class="mt-3 flex items-center space-x-2">
                                    <input type="number" wire:model="new_tier_attribute_value" min="1" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Value">
                                    <span class="text-sm text-gray-500">
                                        @if($pricing_type)
                                            {{ match($pricing_type) {
                                                'halftime' => 'minutes',
                                                'gametime' => 'minutes',
                                                'rounds' => 'rounds', 
                                                'matches' => 'matches',
                                                default => 'units'
                                            } }}
                                        @else
                                            units
                                        @endif
                                    </span>
                                    <input type="number" wire:model="new_tier_price" step="0.01" min="0" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Price">
                                    <span class="text-sm text-gray-500">IQD</span>
                                    <button type="button" wire:click="addPricingTier" class="px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                        Add
                                    </button>
                                </div>
                                @error('pricing_tiers') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" wire:model="is_active" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Game is active
                                </label>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                                Create Game
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Game Modal -->
    @if($showEditModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Edit Game</h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <form wire:submit.prevent="updateGame">
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Game Name</label>
                                    <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category</label>
                                    <select wire:model="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Select Category</option>
                                        <option value="sports">Sports</option>
                                        <option value="shooter">Shooter</option>
                                        <option value="battle_royale">Battle Royale</option>
                                        <option value="action">Action</option>
                                        <option value="sandbox">Sandbox</option>
                                        <option value="racing">Racing</option>
                                    </select>
                                    @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pricing Type</label>
                                <select wire:model="pricing_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Pricing Type</option>
                                    <option value="halftime">Half Time (minutes)</option>
                                    <option value="gametime">Game Time (minutes)</option>
                                    <option value="rounds">Rounds</option>
                                    <option value="matches">Matches</option>
                                    <option value="default">Time (minutes)</option>
                                </select>
                                @error('pricing_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" wire:model="supports_multiplayer" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Supports Multiplayer (1-4 players per seat)
                                </label>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Game description..."></textarea>
                                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <!-- Pricing Tiers -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pricing Tiers</label>
                                <div class="mt-2 space-y-2">
                                    @foreach($pricing_tiers as $index => $tier)
                                        <div class="flex items-center space-x-2">
                                            <input type="number" wire:model="pricing_tiers.{{ $index }}.attribute_value" min="1" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Value">
                                            <span class="text-sm text-gray-500">
                                                @if($pricing_type)
                                                    {{ match($pricing_type) {
                                                        'halftime' => 'minutes',
                                                        'gametime' => 'minutes',
                                                        'rounds' => 'rounds',
                                                        'matches' => 'matches',
                                                        default => 'units'
                                                    } }}
                                                @else
                                                    units
                                                @endif
                                            </span>
                                            <input type="number" wire:model="pricing_tiers.{{ $index }}.price" step="0.01" min="0" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Price">
                                            <span class="text-sm text-gray-500">IQD</span>
                                            <button type="button" wire:click="removePricingTier({{ $index }})" class="text-red-600 hover:text-red-800">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- Add New Tier -->
                                <div class="mt-3 flex items-center space-x-2">
                                    <input type="number" wire:model="new_tier_attribute_value" min="1" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Value">
                                    <span class="text-sm text-gray-500">
                                        @if($pricing_type)
                                            {{ match($pricing_type) {
                                                'halftime' => 'minutes',
                                                'gametime' => 'minutes',
                                                'rounds' => 'rounds',
                                                'matches' => 'matches',
                                                default => 'units'
                                            } }}
                                        @else
                                            units
                                        @endif
                                    </span>
                                    <input type="number" wire:model="new_tier_price" step="0.01" min="0" class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Price">
                                    <span class="text-sm text-gray-500">IQD</span>
                                    <button type="button" wire:click="addPricingTier" class="px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                        Add
                                    </button>
                                </div>
                                @error('pricing_tiers') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" wire:model="is_active" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">
                                    Game is active
                                </label>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button" wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                                Update Game
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Game Availability Modal -->
    @if($showAvailabilityModal && $selectedGameForAvailability)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-10 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">
                            Manage Availability: {{ $selectedGameForAvailability->name }}
                        </h3>
                        <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Bulk Actions -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Bulk Actions</h4>
                                <p class="text-xs text-gray-500">Quickly set availability for all seats</p>
                            </div>
                            <div class="flex space-x-2">
                                <button wire:click="setAllSeatsAvailable({{ $selectedGameForAvailability->id }})" 
                                        class="px-3 py-1 bg-green-600 text-white text-xs font-medium rounded hover:bg-green-700">
                                    Make Available on All Seats
                                </button>
                                <button wire:click="setAllSeatsUnavailable({{ $selectedGameForAvailability->id }})" 
                                        class="px-3 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700">
                                    Make Unavailable on All Seats
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Seat Availability Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($seats as $seat)
                            @php
                                $isAvailable = $selectedGameForAvailability->seats()
                                    ->where('seat_id', $seat->id)
                                    ->where('is_available', true)
                                    ->exists();
                            @endphp
                            <div class="border rounded-lg p-4 {{ $isAvailable ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $seat->name }}</h4>
                                        <p class="text-xs text-gray-500">{{ $seat->console->name }}</p>
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                {{ $isAvailable ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $isAvailable ? 'Available' : 'Unavailable' }}
                                            </span>
                                        </div>
                                    </div>
                                    <button wire:click="toggleGameAvailability({{ $selectedGameForAvailability->id }}, {{ $seat->id }})" 
                                            class="ml-2 p-1 rounded-full {{ $isAvailable ? 'text-red-600 hover:bg-red-100' : 'text-green-600 hover:bg-green-100' }}">
                                        @if($isAvailable)
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary -->
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-blue-900">Availability Summary</h4>
                                <p class="text-xs text-blue-700">
                                    @php
                                        $availableCount = $selectedGameForAvailability->seats()
                                            ->where('is_available', true)
                                            ->count();
                                        $totalSeats = $seats->count();
                                    @endphp
                                    {{ $availableCount }} of {{ $totalSeats }} seats available
                                </p>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-blue-900">{{ $availableCount }}</div>
                                <div class="text-xs text-blue-700">Available Seats</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>