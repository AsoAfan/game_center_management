<?php

use App\Livewire\Customers\CustomerManagement;
use App\Livewire\Seats\SeatManagement;
use App\Livewire\Sessions\SessionManagement;
use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::get('/dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/seats', SeatManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('seats');

Route::get('/sessions', SessionManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('sessions');

Route::get('/customers', CustomerManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('customers');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';
