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
                        Start and manage gaming sessions
                    </p>
                </div>
                <div class="mt-4 flex md:mt-0 md:ml-4">
                    <button wire:click="openStartModal" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Start Session
                    </button>
                </div>
            </div>

            <!-- Available Seats -->
            <div class="mt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Available Seats</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($availableSeats as $seat)
                        <div class="bg-white overflow-hidden shadow rounded-lg" wire:key="seat-{{ $seat->id }}">
                            <div class="p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center">
                                            <h4 class="text-lg font-medium text-gray-900">{{ $seat->name }}</h4>
                                            <div class="ml-2 w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                                        </div>
                                        <p class="text-sm text-gray-500">{{ $seat->location }}</p>
                                        <p class="text-sm text-gray-600">{{ $seat->console->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-lg font-semibold text-green-600">${{ number_format($seat->hourly_rate, 2) }}/hr</p>
                                        <p class="text-xs text-green-600 font-medium">Available</p>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button wire:click="openStartModal({{ $seat->id }})" 
                                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        Start Session
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8 text-gray-500">
                            No available seats
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Sessions List -->
            <div class="mt-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4">All Sessions</h3>
                
                <!-- Flash Messages -->
                @if (session()->has('message'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Sessions Table -->
                <div class="bg-white shadow overflow-hidden sm:rounded-md">
                    <ul class="divide-y divide-gray-200">
                        @forelse($sessions as $session)
                            <li class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                <span class="text-sm font-medium text-gray-700">
                                                    {{ substr($session->customer->name, 0, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $session->customer->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $session->seat->name }} - {{ $session->seat->console->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Started: {{ $session->started_at->format('M j, Y g:i A') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">
                                                ${{ number_format($session->hourly_rate, 2) }}/hr
                                            </div>
                                            @if($session->status === 'active')
                                                <div class="text-sm text-gray-500">
                                                    Duration: {{ $session->calculateDuration() }} min
                                                </div>
                                                <div class="text-sm font-semibold text-green-600">
                                                    Total: ${{ number_format($session->calculateTotal(), 2) }}
                                                </div>
                                            @elseif($session->status === 'completed')
                                                <div class="text-sm text-gray-500">
                                                    Duration: {{ $session->duration_minutes }} min
                                                </div>
                                                <div class="text-sm font-semibold text-blue-600">
                                                    Total: ${{ number_format($session->total_amount, 2) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($session->status === 'active') bg-green-100 text-green-800
                                                @elseif($session->status === 'completed') bg-blue-100 text-blue-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($session->status) }}
                                            </span>
                                        </div>
                                        @if($session->status === 'active')
                                            <button wire:click="openEndModal({{ $session->id }})" 
                                                    class="inline-flex items-center px-3 py-1 border border-red-300 shadow-sm text-xs font-medium rounded text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                End Session
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="px-4 py-4 sm:px-6">
                                <div class="text-center text-gray-500">No sessions found</div>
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
                                <label class="block text-sm font-medium text-gray-700">Customer</label>
                                <select wire:model="customer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} @if($customer->is_vip) (VIP) @endif</option>
                                    @endforeach
                                </select>
                                @error('customer_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Seat</label>
                                <select wire:model="seat_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Seat</option>
                                    @foreach($availableSeats as $seat)
                                        <option value="{{ $seat->id }}">{{ $seat->name }} - {{ $seat->console->name }} (${{ number_format($seat->hourly_rate, 2) }}/hr)</option>
                                    @endforeach
                                </select>
                                @error('seat_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
                                    <span class="text-gray-600">Customer:</span>
                                    <span class="font-medium">{{ $selectedSession->customer->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Seat:</span>
                                    <span class="font-medium">{{ $selectedSession->seat->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Console:</span>
                                    <span class="font-medium">{{ $selectedSession->seat->console->name }}</span>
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
                                    <span class="font-medium">${{ number_format($selectedSession->hourly_rate, 2) }}/hr</span>
                                </div>
                                <div class="flex justify-between border-t pt-2">
                                    <span class="text-gray-900 font-semibold">Total Amount:</span>
                                    <span class="font-bold text-lg text-green-600">${{ number_format($selectedSession->calculateTotal(), 2) }}</span>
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
</div>
