<?php

use App\Livewire\Consoles\ConsoleManagement;
use App\Livewire\Dashboard;
use App\Livewire\Games\GameManagement;
use App\Livewire\Products\ProductManagement;
use App\Livewire\Purchases\PurchaseManagement;
use App\Livewire\Seats\SeatManagement;
use App\Livewire\Sessions\SessionManagement;
use App\Livewire\Settings\SettingManagement;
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

Route::get('/products', ProductManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('products');

Route::get('/purchases', PurchaseManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('purchases');

Route::get('/games', GameManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('games');

Route::get('/consoles', ConsoleManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('consoles');

Route::get('/settings', SettingManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('settings');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
