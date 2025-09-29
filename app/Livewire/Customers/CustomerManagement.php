<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $editingCustomer = null;
    // Form fields
    public $name = '';
    public $phone = '';
    public $email = '';
    public $is_vip = false;
    public $notes = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:255',
        'email' => 'nullable|email|max:255',
        'is_vip' => 'boolean',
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

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(Customer $customer)
    {
        $this->editingCustomer = $customer;
        $this->name = $customer->name;
        $this->phone = $customer->phone;
        $this->email = $customer->email;
        $this->is_vip = $customer->is_vip;
        $this->notes = $customer->notes;
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->editingCustomer = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->is_vip = false;
        $this->notes = '';
    }

    public function createCustomer()
    {
        $this->validate();

        Customer::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'is_vip' => $this->is_vip,
            'notes' => $this->notes,
        ]);

        $this->closeModals();
        session()->flash('message', 'Customer created successfully!');
    }

    public function updateCustomer()
    {
        $this->validate();

        $this->editingCustomer->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'is_vip' => $this->is_vip,
            'notes' => $this->notes,
        ]);

        $this->closeModals();
        session()->flash('message', 'Customer updated successfully!');
    }

    public function render()
    {
        $customers = Customer::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('phone', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%');
        })
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.customers.customer-management', [
            'customers' => $customers,
        ])->layout('components.layouts.sidebar');
    }
}
