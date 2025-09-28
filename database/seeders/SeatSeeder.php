<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consoles = \App\Models\Console::all();

        $seats = [
            ['name' => 'Seat 1', 'location' => 'Room A', 'console_id' => 1, 'hourly_rate' => 15.0, 'notes' => 'Premium seat with 4K TV'],
            ['name' => 'Seat 2', 'location' => 'Room A', 'console_id' => 1, 'hourly_rate' => 15.0, 'notes' => 'Premium seat with 4K TV'],
            ['name' => 'Seat 3', 'location' => 'Room A', 'console_id' => 2, 'hourly_rate' => 12.0, 'notes' => 'Standard seat'],
            ['name' => 'Seat 4', 'location' => 'Room A', 'console_id' => 2, 'hourly_rate' => 12.0, 'notes' => 'Standard seat'],
            ['name' => 'Seat 5', 'location' => 'Room B', 'console_id' => 3, 'hourly_rate' => 15.0, 'notes' => 'Premium Xbox seat'],
            ['name' => 'Seat 6', 'location' => 'Room B', 'console_id' => 3, 'hourly_rate' => 15.0, 'notes' => 'Premium Xbox seat'],
            ['name' => 'Seat 7', 'location' => 'Room B', 'console_id' => 4, 'hourly_rate' => 12.0, 'notes' => 'Standard Xbox seat'],
            ['name' => 'Seat 8', 'location' => 'Room B', 'console_id' => 4, 'hourly_rate' => 12.0, 'notes' => 'Standard Xbox seat'],
            ['name' => 'Seat 9', 'location' => 'Room C', 'console_id' => 5, 'hourly_rate' => 10.0, 'notes' => 'Nintendo Switch seat'],
            ['name' => 'Seat 10', 'location' => 'Room C', 'console_id' => 5, 'hourly_rate' => 10.0, 'notes' => 'Nintendo Switch seat'],
            ['name' => 'Seat 11', 'location' => 'Room C', 'console_id' => 6, 'hourly_rate' => 20.0, 'notes' => 'High-end PC gaming'],
            ['name' => 'Seat 12', 'location' => 'Room C', 'console_id' => 6, 'hourly_rate' => 20.0, 'notes' => 'High-end PC gaming'],
        ];

        foreach ($seats as $seat) {
            \App\Models\Seat::create($seat);
        }
    }
}
