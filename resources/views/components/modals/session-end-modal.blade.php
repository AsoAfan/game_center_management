<x-independent-modal
    modal-id="session-end-modal"
    title="End Session"
    description="Complete the gaming session"
    icon-color="red"
    max-width="lg"
>
    <x-slot name="icon">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </x-slot>

    @if($selectedSession)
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
                            <span class="font-medium text-gray-900 dark:text-white truncate ml-2">{{ $selectedSession->game_name }} ({{ $selectedSession->game_attribute_value }})</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 dark:text-gray-400">Players:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->number_of_players }} Player{{ $selectedSession->number_of_players > 1 ? 's' : '' }}</span>
                        </div>
                    @endif
                       @if($selectedSession->game && $selectedSession->game->pricing_type === 'gametime')
                           <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                               <span class="text-gray-600 dark:text-gray-400 font-semibold">Play Time:</span>
                               <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->getFormattedDuration() }}</span>
                           </div>
                           <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                               <span class="text-gray-600 dark:text-gray-400 font-semibold">Time Used:</span>
                               <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->calculateDuration() % $selectedSession->game_attribute_value }}/{{ $selectedSession->game_attribute_value }} minutes</span>
                           </div>
                           <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                               <span class="text-gray-600 dark:text-gray-400 font-semibold">Sessions:</span>
                               <span class="font-medium text-gray-900 dark:text-white">{{ floor($selectedSession->calculateDuration() / $selectedSession->game_attribute_value) }} session{{ floor($selectedSession->calculateDuration() / $selectedSession->game_attribute_value) > 1 ? 's' : '' }}</span>
                           </div>
                           <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                               <span class="text-gray-600 dark:text-gray-400 font-semibold">Price per Session:</span>
                               <span class="font-medium text-gray-900 dark:text-white">{{ number_format($selectedSession->getPricePerTimeBlock()) }} IQD</span>
                           </div>
                       @else
                           <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                               <span class="text-gray-600 dark:text-gray-400 font-semibold">Play Time:</span>
                               <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->getFormattedDuration() }}</span>
                           </div>
                       @endif
                       @if($selectedSession->game && ($selectedSession->game->pricing_type === 'matches' || $selectedSession->game->pricing_type === 'halftime'))
                           @if($selectedSession->game->pricing_type === 'matches')
                               <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                                   <span class="text-gray-600 dark:text-gray-400 font-semibold">Games Played:</span>
                                   <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->getMatchesPlayed() }} game{{ $selectedSession->getMatchesPlayed() > 1 ? 's' : '' }}</span>
                               </div>
                               <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                                   <span class="text-gray-600 dark:text-gray-400 font-semibold">Price per Game:</span>
                                   <span class="font-medium text-gray-900 dark:text-white">{{ number_format($selectedSession->getSessionSummary()['price_per_match']) }} IQD</span>
                               </div>
                           @elseif($selectedSession->game->pricing_type === 'halftime')
                               <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                                   <span class="text-gray-600 dark:text-gray-400 font-semibold">Games Played:</span>
                                   <span class="font-medium text-gray-900 dark:text-white">{{ $selectedSession->getMatchesPlayed() }} game{{ $selectedSession->getMatchesPlayed() > 1 ? 's' : '' }}</span>
                               </div>
                               <div class="flex justify-between items-center border-t border-gray-200 dark:border-gray-600 pt-2">
                                   <span class="text-gray-600 dark:text-gray-400 font-semibold">Price per Game:</span>
                                   <span class="font-medium text-gray-900 dark:text-white">{{ number_format($selectedSession->game->calculatePrice($selectedSession->game_attribute_value)) }} IQD</span>
                               </div>
                           @endif
                       @endif
                       <div class="flex justify-between items-center border-t-2 border-green-200 dark:border-green-600 pt-2">
                           <span class="text-gray-900 dark:text-white font-bold text-lg">Total Price:</span>
                           <div class="text-right">
                               <div class="font-bold text-green-600 dark:text-green-400 text-lg">{{ number_format($selectedSession->calculateTotal()) }} IQD</div>
                               <div class="text-xs text-gray-500 dark:text-gray-400">Actual: {{ number_format($selectedSession->getActualTotal(), 2) }} IQD</div>
                           </div>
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
    @else
        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
            No session selected for ending.
        </div>
    @endif

    <x-slot name="footer">
        <button type="button" onclick="ModalManager.close('session-end-modal')" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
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
    </x-slot>
</x-independent-modal>
