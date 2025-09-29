<div>
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gaming Seats</h1>
                <p class="mt-2 text-gray-600">Manage active gaming sessions - Press F1-F11 for quick seat access</p>
            </div>
            <div class="flex items-center space-x-3">
                <button wire:click="refreshData" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        @php
            $activeSessions = $seats->map(function($seat) {
                return $seat->sessions()->where('status', 'active')->first();
            })->filter();
            $availableSeats = $seats->count() - $activeSessions->count();
        @endphp
        
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Available Seats</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $availableSeats }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Sessions</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $activeSessions->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Seats</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $seats->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Utilization</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $seats->count() > 0 ? round(($activeSessions->count() / $seats->count()) * 100) : 0 }}%</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gaming Seats Grid -->
    <div class="space-y-6">
        <h2 class="text-xl font-semibold text-gray-900">Gaming Seats</h2>
        
        <!-- Available Seats Row -->
        <div class="space-y-4">
            <h3 class="text-lg font-medium text-gray-700 flex items-center">
                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                Available Seats
            </h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($seats as $seat)
                    @php
                        $activeSession = $seat->sessions()->where('status', 'active')->first();
                    @endphp
                    @if(!$activeSession)
                        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-green-200 hover:border-green-300 transition-all duration-200 hover:shadow-md" wire:key="seat-{{ $seat->id }}">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-semibold text-gray-900">{{ $seat->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $seat->console->name }}</p>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                        <span class="text-sm font-medium text-green-600">Available</span>
                                    </div>
                                </div>

                                <div class="mb-6">
                                    <div class="text-center">
                                        <p class="text-2xl font-bold text-indigo-600">{{ number_format($seat->hourly_rate) }} IQD/hr</p>
                                        <p class="text-sm text-gray-500">Base rate</p>
                                    </div>
                                </div>

                                <button wire:click="openStartModal({{ $seat->id }})" 
                                        class="w-full inline-flex justify-center items-center px-4 py-3 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Start Session
                                </button>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Active Sessions Row -->
        @if($activeSessions->count() > 0)
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gray-700 flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                    Active Sessions ({{ $activeSessions->count() }})
                </h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($seats as $seat)
                        @php
                            $activeSession = $seat->sessions()->where('status', 'active')->first();
                        @endphp
                        @if($activeSession)
                            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-red-200 hover:border-red-300 transition-all duration-200 hover:shadow-md" wire:key="active-seat-{{ $seat->id }}">
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <h4 class="text-lg font-semibold text-gray-900">{{ $seat->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $seat->console->name }}</p>
                                        </div>
                                        <div class="flex items-center">
                                            <div class="w-3 h-3 bg-red-500 rounded-full mr-2 animate-pulse"></div>
                                            <span class="text-sm font-medium text-red-600">Active</span>
                                        </div>
                                    </div>

                                    <!-- Session Info Card -->
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                                        <div class="space-y-3">
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm font-medium text-red-800">Game:</span>
                                                <span class="text-sm text-red-600 font-medium">{{ $activeSession->game_name }}</span>
                                            </div>
                                            
                                            @if($activeSession->game && $activeSession->game_attribute_value)
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm font-medium text-red-800">{{ $activeSession->game->getPricingTypeLabel() }}:</span>
                                                    <span class="text-sm text-red-600">{{ $activeSession->game_attribute_value }} {{ $activeSession->game->getAttributeUnit() }}</span>
                                                </div>
                                                
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm font-medium text-red-800">Players:</span>
                                                    <div class="flex items-center space-x-1">
                                                        @if($activeSession->game->supports_multiplayer)
                                                            @for($i = 1; $i <= 4; $i++)
                                                                <button wire:click="updatePlayerCount({{ $activeSession->id }}, {{ $i }})" 
                                                                        class="w-6 h-6 rounded-full text-xs font-medium transition-colors
                                                                        @if($activeSession->number_of_players == $i) bg-indigo-600 text-white
                                                                        @else bg-gray-200 text-gray-700 hover:bg-gray-300
                                                                        @endif">
                                                                    {{ $i }}
                                                                </button>
                                                            @endfor
                                                        @else
                                                            <span class="text-sm text-red-600">1 (Single Player)</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm font-medium text-red-800">Game Price ({{ $activeSession->number_of_players }}x):</span>
                                                    <span class="text-sm text-red-600 font-medium">{{ number_format($activeSession->calculateGamePrice()) }} IQD</span>
                                                </div>
                                                
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm font-medium text-red-800">Seat Price:</span>
                                                    <span class="text-sm text-red-600 font-medium">{{ number_format($activeSession->calculateSeatPrice()) }} IQD</span>
                                                </div>
                                            @endif
                                            
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm font-medium text-red-800">Started:</span>
                                                <span class="text-sm text-red-600">{{ $activeSession->started_at->format('H:i:s') }}</span>
                                            </div>
                                            
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm font-medium text-red-800">Duration:</span>
                                                <span class="text-sm text-red-600 font-medium">{{ $activeSession->calculateDuration() }} min</span>
                                            </div>
                                            
                                            <div class="flex justify-between items-center border-t border-red-200 pt-2">
                                                <span class="text-sm font-bold text-red-800">Total:</span>
                                                <span class="text-sm font-bold text-red-600">{{ number_format($activeSession->calculateTotal()) }} IQD</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="space-y-2">
                                        <button wire:click="openEndModal({{ $activeSession->id }})" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Stop Session
                                        </button>
                                        
                                        <div class="grid grid-cols-2 gap-2">
                                            <button wire:click="openPurchaseModal({{ $activeSession->id }})" 
                                                    class="inline-flex justify-center items-center px-3 py-2 border border-transparent text-xs font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                </svg>
                                                Add Purchase
                                            </button>
                                            
                                            <button wire:click="openEndWithPurchaseModal({{ $activeSession->id }})" 
                                                    class="inline-flex justify-center items-center px-3 py-2 border border-transparent text-xs font-medium rounded-lg text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                </svg>
                                                Stop + Buy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Recent Sessions Section -->
    <div class="mt-12">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Recent Sessions</h2>
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flow-root">
                    <ul class="-my-5 divide-y divide-gray-200">
                        @forelse($sessions as $session)
                        <li class="py-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ $session->seat->name }} - {{ $session->seat->console->name }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                Game: {{ $session->game_name ?? 'Not specified' }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-4">
                                            <div class="text-right">
                                                <p class="text-sm font-medium text-gray-900">
                                                    {{ number_format($session->total_amount ?? $session->calculateTotal()) }} IQD
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ $session->calculateDuration() }} min
                                                </p>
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
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="py-4">
                            <div class="text-center text-gray-500 py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No recent sessions</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating a new gaming session.</p>
                            </div>
                        </li>
                        @endforelse
                    </ul>
                </div>
                
                @if($sessions->hasPages())
                    <div class="mt-6">
                        {{ $sessions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Auto-refresh every 30 seconds -->
    <div wire:poll.30s="loadDashboardData"></div>

    <!-- Include all the improved modals -->
    @include('livewire.sessions.session-management-modals-improved')
</div>
