<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Seat;
use App\Models\Session;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalSeats;
    public $availableSeats;
    public $occupiedSeats;
    public $activeSessions;
    public $todayRevenue;
    public $todayProductSales;
    public $lowStockProducts;
    public $recentSessions;
    public $recentPurchases;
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

        // Calculate today's session revenue
        $sessionRevenue = Session::where('status', 'completed')
            ->whereDate('ended_at', today())
            ->sum('total_amount') ?? 0;

        // Calculate today's product sales
        $this->todayProductSales = Purchase::whereDate('purchased_at', today())
            ->sum('total_amount') ?? 0;

        // Total revenue = session revenue + product sales
        $this->todayRevenue = $sessionRevenue + $this->todayProductSales;

        // Count low stock products
        $this->lowStockProducts = Product::where('is_active', true)
            ->whereRaw('stock_quantity <= min_stock')
            ->count();

        // Get recent sessions
        $this->recentSessions = Session::with(['seat.console'])
            ->latest('started_at')
            ->limit(5)
            ->get();

        // Get recent purchases
        $this->recentPurchases = Purchase::with(['product', 'seat'])
            ->latest('purchased_at')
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
            'message' => "Session started at {$data['seat_name']} - Game: {$data['game_name']}",
            'time' => now()->format('H:i:s')
        ];
        $this->loadDashboardData();
    }

    public function handleSessionEnded($data)
    {
        $this->notifications[] = [
            'type' => 'info',
            'message' => "Session ended at {$data['seat_name']} - Total: " . number_format($data['total_amount']) . ' IQD',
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
            ->layout('components.layouts.sidebar');
    }
}
