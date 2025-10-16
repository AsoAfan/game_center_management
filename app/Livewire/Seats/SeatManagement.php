<?php

namespace App\Livewire\Seats;

use App\Models\Console;
use App\Models\Seat;
use Livewire\Component;
use Livewire\WithPagination;

class SeatManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $filterStatus = '';

    public $filterConsole = '';

    public $showCreateModal = false;

    public $showEditModal = false;

    public $editingSeat = null;

    // Form fields
    public $name = '';

    public $console_id = '';

    public $hourly_rate = '';

    public $notes = '';

    public $status = 'available';

    public $description = '';

    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'console_id' => 'required|exists:consoles,id',
        'hourly_rate' => 'required|numeric|min:0',
        'notes' => 'nullable|string',
        'status' => 'required|in:available,occupied,maintenance,reserved',
    ];

    public function mount()
    {
        $this->loadSeats();
    }

    public function loadSeats()
    {
        // This will be called by the view
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedFilterConsole()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(Seat $seat)
    {
        $this->editingSeat = $seat;
        $this->name = $seat->name;
        $this->console_id = $seat->console_id;
        $this->hourly_rate = $seat->hourly_rate;
        $this->notes = $seat->notes;
        $this->status = $seat->status;
        $this->description = $seat->description ?? '';
        $this->is_active = $seat->is_active;
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->editingSeat = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->console_id = '';
        $this->hourly_rate = '';
        $this->notes = '';
        $this->status = 'available';
        $this->description = '';
        $this->is_active = true;
    }

    public function createSeat()
    {
        $this->validate();

        Seat::create([
            'name' => $this->name,
            'console_id' => $this->console_id,
            'hourly_rate' => $this->hourly_rate,
            'notes' => $this->notes,
            'status' => $this->status,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Seat created successfully!');
    }

    public function updateSeat()
    {
        $this->validate();

        $this->editingSeat->update([
            'name' => $this->name,
            'console_id' => $this->console_id,
            'hourly_rate' => $this->hourly_rate,
            'notes' => $this->notes,
            'status' => $this->status,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Seat updated successfully!');
    }

    public function deleteSeat(Seat $seat)
    {
        $seat->update(['is_active' => false]);
        session()->flash('message', 'Seat deactivated successfully!');
    }

    public function toggleSeatStatus(Seat $seat)
    {
        $newStatus = $seat->status === 'available' ? 'maintenance' : 'available';
        $seat->update(['status' => $newStatus]);

        // Dispatch event for real-time updates
        $this->dispatch('seat-status-changed', [
            'seat_name' => $seat->name,
            'status' => $newStatus,
        ]);

        session()->flash('message', "Seat status updated to {$newStatus}!");
    }

    public function render()
    {
        $seats = Seat::with('console')
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->when($this->filterConsole, function ($query) {
                $query->where('console_id', $this->filterConsole);
            })
            ->orderByRaw('CAST(SUBSTRING(name, 4) AS INTEGER)')
            ->paginate(12);

        $consoles = Console::where('is_active', true)->orderBy('name')->get();

        return view('livewire.seats.seat-management', [
            'seats' => $seats,
            'consoles' => $consoles,
        ])->layout('components.layouts.sidebar');
    }
}
