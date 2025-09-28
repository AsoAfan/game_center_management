<?php

namespace App\Livewire\Sessions;

use App\Models\Customer;
use App\Models\Seat;
use App\Models\Session;
use Livewire\Component;
use Livewire\WithPagination;

class SessionManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $showStartModal = false;
    public $showEndModal = false;
    public $selectedSeat = null;
    public $selectedCustomer = null;
    public $selectedSession = null;
    // Start session form
    public $customer_id = '';
    public $seat_id = '';
    public $notes = '';

    protected $rules = [
        'customer_id' => 'required|exists:customers,id',
        'seat_id' => 'required|exists:seats,id',
        'notes' => 'nullable|string',
    ];

    public function mount()
    {
        // Load initial data
    }

    public function loadDashboardData()
    {
        // This method is called by the auto-refresh polling
        // The data will be refreshed automatically
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function openStartModal(Seat $seat = null)
    {
        $this->selectedSeat = $seat;
        $this->seat_id = $seat ? $seat->id : '';
        $this->customer_id = '';
        $this->notes = '';
        $this->showStartModal = true;
    }

    public function openEndModal(Session $session)
    {
        $this->selectedSession = $session;
        $this->showEndModal = true;
    }

    public function closeModals()
    {
        $this->showStartModal = false;
        $this->showEndModal = false;
        $this->selectedSeat = null;
        $this->selectedSession = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->customer_id = '';
        $this->seat_id = '';
        $this->notes = '';
    }

    public function startSession()
    {
        $this->validate();

        $seat = Seat::find($this->seat_id);

        if ($seat->status !== 'available') {
            session()->flash('error', 'This seat is not available!');
            return;
        }

        $session = Session::create([
            'seat_id' => $this->seat_id,
            'customer_id' => $this->customer_id,
            'started_at' => now(),
            'hourly_rate' => $seat->hourly_rate,
            'status' => 'active',
            'notes' => $this->notes,
        ]);

        // Update seat status
        $seat->update(['status' => 'occupied']);

        // Dispatch event for real-time updates
        $this->dispatch('session-started', [
            'customer_name' => $session->customer->name,
            'seat_name' => $seat->name,
            'console_name' => $seat->console->name,
        ]);

        $this->closeModals();
        session()->flash('message', 'Session started successfully!');
    }

    public function endSession()
    {
        if (!$this->selectedSession) {
            return;
        }

        $customerName = $this->selectedSession->customer->name;
        $seatName = $this->selectedSession->seat->name;
        $totalAmount = $this->selectedSession->calculateTotal();

        $this->selectedSession->endSession();

        // Dispatch event for real-time updates
        $this->dispatch('session-ended', [
            'customer_name' => $customerName,
            'seat_name' => $seatName,
            'total_amount' => $totalAmount,
        ]);

        $this->closeModals();
        session()->flash('message', 'Session ended successfully!');
    }

    public function render()
    {
        $sessions = Session::with(['seat.console', 'customer'])
            ->when($this->search, function ($query) {
                $query->whereHas('customer', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('seat', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status', $this->filterStatus);
            })
            ->latest('started_at')
            ->paginate(15);

        $availableSeats = Seat::where('status', 'available')
            ->where('is_active', true)
            ->with('console')
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('livewire.sessions.session-management', [
            'sessions' => $sessions,
            'availableSeats' => $availableSeats,
            'customers' => $customers,
        ])->layout('components.layouts.app');
    }
}
