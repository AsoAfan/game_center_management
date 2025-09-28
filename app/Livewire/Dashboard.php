<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Seat;
use App\Models\Session;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalSeats;
    public $availableSeats;
    public $occupiedSeats;
    public $activeSessions;
    public $totalCustomers;
    public $todayRevenue;
    public $recentSessions;
    public $notifications = [];
    public $showNotifications = false;

    public function mount()
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData()
    {
        $this->totalSeats = Seat::where('is_active', true)->count();
        $this->availableSeats = Seat::where('is_active', true)->where('status', 'available')->count();
        $this->occupiedSeats = Seat::where('is_active', true)->where('status', 'occupied')->count();
        $this->activeSessions = Session::where('status', 'active')->count();
        $this->totalCustomers = Customer::count();

        // Calculate today's revenue
        $this->todayRevenue = Session::where('status', 'completed')
            ->whereDate('ended_at', today())
            ->sum('total_amount') ?? 0;

        // Get recent sessions
        $this->recentSessions = Session::with(['seat.console', 'customer'])
            ->latest('started_at')
            ->limit(5)
            ->get();
    }

    public function refreshData()
    {
        $this->loadDashboardData();
        $this->dispatch('data-refreshed');
    }

    public function toggleNotifications()
    {
        $this->showNotifications = !$this->showNotifications;
    }

    public function clearNotifications()
    {
        $this->notifications = [];
    }

    public function getListeners()
    {
        return [
            'session-started' => 'handleSessionStarted',
            'session-ended' => 'handleSessionEnded',
            'seat-status-changed' => 'handleSeatStatusChanged',
        ];
    }

    public function handleSessionStarted($data)
    {
        $this->notifications[] = [
            'type' => 'success',
            'message' => "Session started for {$data['customer_name']} at {$data['seat_name']}",
            'time' => now()->format('H:i:s')
        ];
        $this->loadDashboardData();
    }

    public function handleSessionEnded($data)
    {
        $this->notifications[] = [
            'type' => 'info',
            'message' => "Session ended for {$data['customer_name']} - Total: \$" . number_format($data['total_amount'], 2),
            'time' => now()->format('H:i:s')
        ];
        $this->loadDashboardData();
    }

    public function handleSeatStatusChanged($data)
    {
        $this->notifications[] = [
            'type' => 'warning',
            'message' => "Seat {$data['seat_name']} status changed to {$data['status']}",
            'time' => now()->format('H:i:s')
        ];
        $this->loadDashboardData();
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('components.layouts.app');
    }
}
