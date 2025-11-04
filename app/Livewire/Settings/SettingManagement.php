<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Livewire\Component;

class SettingManagement extends Component
{
    // Define available settings with user-friendly labels
    protected array $settingDefinitions = [
        'general' => [
            'app_name' => [
                'label' => 'Application Name',
                'description' => 'The name of your game center',
                'type' => 'text',
                'placeholder' => 'My Game Center',
                'icon' => 'building',
            ],
            'default_currency' => [
                'label' => 'Default Currency',
                'description' => 'Currency symbol displayed throughout the system',
                'type' => 'text',
                'placeholder' => 'IQD',
                'icon' => 'currency',
            ],
            'business_hours_start' => [
                'label' => 'Business Hours (Start)',
                'description' => 'Opening time (24-hour format)',
                'type' => 'time',
                'icon' => 'clock',
            ],
            'business_hours_end' => [
                'label' => 'Business Hours (End)',
                'description' => 'Closing time (24-hour format)',
                'type' => 'time',
                'icon' => 'clock',
            ],
        ],
        'security' => [
            'revenue_password' => [
                'label' => 'Revenue Password',
                'description' => 'Password to access revenue reports and financial data',
                'type' => 'password',
                'placeholder' => 'Enter new password',
                'icon' => 'lock',
            ],
        ],
        'notifications' => [
            'low_stock_notification' => [
                'label' => 'Low Stock Notification',
                'description' => 'Enable notifications when products are running low on stock',
                'type' => 'checkbox',
                'icon' => 'package',
            ],
            'session_reminder' => [
                'label' => 'Session Reminder',
                'description' => 'Enable reminders for long-running sessions',
                'type' => 'checkbox',
                'icon' => 'clock',
            ],
            'session_reminder_threshold' => [
                'label' => 'Session Reminder Threshold (minutes)',
                'description' => 'Alert when sessions exceed this duration (in minutes)',
                'type' => 'number',
                'placeholder' => '120',
                'icon' => 'timer',
            ],
        ],
    ];

    public $settings = [];

    public $showEditModal = false;

    public $editingKey = '';

    public $editingValue = '';

    public $editingLabel = '';

    public $editingDescription = '';

    public $editingType = 'text';

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $this->settings = [];
        foreach ($this->settingDefinitions as $category => $definitions) {
            foreach ($definitions as $key => $definition) {
                $setting = Setting::where('key', $key)->first();
                $this->settings[$category][$key] = [
                    'key' => $key,
                    'label' => $definition['label'],
                    'description' => $definition['description'],
                    'type' => $definition['type'],
                    'placeholder' => $definition['placeholder'] ?? '',
                    'value' => $setting?->value ?? '',
                ];
            }
        }
    }

    public function openEditModal(string $key, string $category)
    {
        if (! isset($this->settings[$category][$key])) {
            return;
        }

        $setting = $this->settings[$category][$key];
        $this->editingKey = $key;
        // For password fields, don't show the hashed value
        if ($setting['type'] === 'password') {
            $this->editingValue = '';
        } elseif ($setting['type'] === 'checkbox') {
            // For checkboxes, convert to boolean
            $this->editingValue = ($setting['value'] === '1' || $setting['value'] === 'true' || $setting['value'] === 'on');
        } elseif ($setting['type'] === 'number') {
            // For numbers, ensure it's a valid integer
            $this->editingValue = $setting['value'] ? (int) $setting['value'] : '';
        } else {
            $this->editingValue = $setting['value'];
        }
        $this->editingLabel = $setting['label'];
        $this->editingDescription = $setting['description'];
        $this->editingType = $setting['type'];
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showEditModal = false;
        $this->editingKey = '';
        $this->editingValue = '';
        $this->editingLabel = '';
        $this->editingDescription = '';
        $this->editingType = 'text';
    }

    public function updateSetting()
    {
        if (! $this->editingKey) {
            return;
        }

        // Validate based on type
        if ($this->editingType === 'password') {
            // Only update password if a new value was provided
            if ($this->editingValue) {
                Setting::set($this->editingKey, bcrypt($this->editingValue));
                session()->flash('message', $this->editingLabel.' updated successfully!');
            } else {
                session()->flash('error', 'Please enter a new password to update.');

                return;
            }
        } elseif ($this->editingType === 'checkbox') {
            // Convert boolean to string
            Setting::set($this->editingKey, $this->editingValue ? '1' : '0');
            session()->flash('message', $this->editingLabel.' updated successfully!');
        } elseif ($this->editingType === 'number') {
            // Validate number input
            $value = (int) $this->editingValue;
            if ($value < 0) {
                session()->flash('error', 'Please enter a valid positive number.');

                return;
            }
            Setting::set($this->editingKey, (string) $value);
            session()->flash('message', $this->editingLabel.' updated successfully!');
        } else {
            Setting::set($this->editingKey, $this->editingValue ?? '');
            session()->flash('message', $this->editingLabel.' updated successfully!');
        }

        $this->loadSettings();
        $this->closeModals();
    }

    public function getSettingCategories(): array
    {
        return [
            'general' => 'General Settings',
            'security' => 'Security',
            'notifications' => 'Notifications',
        ];
    }

    public function render()
    {
        $categories = $this->getSettingCategories();

        return view('livewire.settings.setting-management', [
            'categories' => $categories,
            'settingDefinitions' => $this->settingDefinitions,
        ])->layout('components.layouts.sidebar');
    }
}
