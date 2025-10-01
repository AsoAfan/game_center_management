<?php

namespace App\Livewire\Games;

use App\Models\Game;
use App\Models\Seat;
use Livewire\Component;
use Livewire\WithPagination;

class GameManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterCategory = '';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showAvailabilityModal = false;
    public $editingGame = null;
    public $selectedGameForAvailability = null;
    // Form fields
    public $name = '';
    public $category = '';
    public $pricing_type = '';
    public $supports_multiplayer = false;
    public $pricing_tiers = [];
    public $description = '';
    public $is_active = true;
    // Pricing tier management
    public $new_tier_attribute_value = '';
    public $new_tier_price = '';

    protected function rules()
    {
        // Filter out empty pricing tiers before validation
        $validTiers = array_filter($this->pricing_tiers, function ($tier) {
            return !empty($tier['attribute_value']) && !empty($tier['price']);
        });

        return [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'pricing_type' => 'required|string|max:255',
            'pricing_tiers' => 'required|array|min:1',
            'pricing_tiers.*.attribute_value' => 'required|integer|min:1',
            'pricing_tiers.*.price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        // Load initial data
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterCategory()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        // Initialize with one empty pricing tier
        $this->pricing_tiers = [
            ['attribute_value' => '', 'price' => '']
        ];
        $this->showCreateModal = true;
    }

    public function openEditModal(Game $game)
    {
        $this->editingGame = $game;
        $this->name = $game->name;
        $this->category = $game->category;
        $this->pricing_type = $game->pricing_type;
        $this->supports_multiplayer = $game->supports_multiplayer;
        $this->pricing_tiers = $game->pricing_tiers ?? [];
        $this->description = $game->description;
        $this->is_active = $game->is_active;
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showAvailabilityModal = false;
        $this->editingGame = null;
        $this->selectedGameForAvailability = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->category = '';
        $this->pricing_type = '';
        $this->supports_multiplayer = false;
        $this->pricing_tiers = [];
        $this->description = '';
        $this->is_active = true;
        $this->new_tier_attribute_value = '';
        $this->new_tier_price = '';
    }

    public function addPricingTier()
    {
        // Add a new empty pricing tier
        $this->pricing_tiers[] = [
            'attribute_value' => '',
            'price' => '',
        ];
    }

    public function removePricingTier($index)
    {
        unset($this->pricing_tiers[$index]);
        $this->pricing_tiers = array_values($this->pricing_tiers);
    }

    public function createGame()
    {
        // Filter out empty pricing tiers
        $validTiers = array_filter($this->pricing_tiers, function ($tier) {
            return !empty($tier['attribute_value']) && !empty($tier['price']);
        });

        // Update pricing_tiers with only valid tiers
        $this->pricing_tiers = array_values($validTiers);

        $this->validate();

        Game::create([
            'name' => $this->name,
            'category' => $this->category,
            'pricing_type' => $this->pricing_type,
            'supports_multiplayer' => $this->supports_multiplayer,
            'pricing_tiers' => $this->pricing_tiers,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Game created successfully!');
    }

    public function updateGame()
    {
        // Filter out empty pricing tiers
        $validTiers = array_filter($this->pricing_tiers, function ($tier) {
            return !empty($tier['attribute_value']) && !empty($tier['price']);
        });

        // Update pricing_tiers with only valid tiers
        $this->pricing_tiers = array_values($validTiers);

        $this->validate();

        $this->editingGame->update([
            'name' => $this->name,
            'category' => $this->category,
            'pricing_type' => $this->pricing_type,
            'supports_multiplayer' => $this->supports_multiplayer,
            'pricing_tiers' => $this->pricing_tiers,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Game updated successfully!');
    }

    public function toggleGameStatus(Game $game)
    {
        $game->update(['is_active' => !$game->is_active]);
        $status = $game->is_active ? 'activated' : 'deactivated';
        session()->flash('message', "Game {$status} successfully!");
    }

    public function openAvailabilityModal(Game $game)
    {
        $this->selectedGameForAvailability = $game;
        $this->showAvailabilityModal = true;
    }

    public function toggleGameAvailability(Game $game, Seat $seat)
    {
        $currentAvailability = $game->seats()->where('seat_id', $seat->id)->first();

        if ($currentAvailability) {
            // Toggle existing availability
            $game->seats()->updateExistingPivot($seat->id, [
                'is_available' => !$currentAvailability->pivot->is_available,
                'updated_at' => now(),
            ]);
        } else {
            // Add new availability (default to true)
            $game->seats()->attach($seat->id, [
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        session()->flash('message', "Availability updated for {$seat->name}!");
    }

    public function setAllSeatsAvailable(Game $game)
    {
        $seats = Seat::where('is_active', true)->get();

        foreach ($seats as $seat) {
            $game->seats()->syncWithoutDetaching([
                $seat->id => [
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        session()->flash('message', 'Game is now available on all seats!');
    }

    public function setAllSeatsUnavailable(Game $game)
    {
        $game->seats()->updateExistingPivot(
            $game->seats()->pluck('seat_id')->toArray(),
            ['is_available' => false, 'updated_at' => now()]
        );

        session()->flash('message', 'Game is now unavailable on all seats!');
    }

    public function render()
    {
        $games = Game::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('category', 'like', '%' . $this->search . '%');
        })
            ->when($this->filterCategory, function ($query) {
                $query->where('category', $this->filterCategory);
            })
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15);

        $categories = Game::distinct()->pluck('category')->sort();
        $seats = Seat::where('is_active', true)->orderBy('name')->get();

        return view('livewire.games.game-management', [
            'games' => $games,
            'categories' => $categories,
            'seats' => $seats,
        ])->layout('components.layouts.sidebar');
    }
}
