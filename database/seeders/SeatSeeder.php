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
            ['name' => 'TV 1', 'console_id' => 1, 'hourly_rate' => 2000, 'notes' => 'PS5 with 4K TV'],
            ['name' => 'TV 2', 'console_id' => 1, 'hourly_rate' => 2000, 'notes' => 'PS5 with 4K TV'],
            ['name' => 'TV 3', 'console_id' => 2, 'hourly_rate' => 1500, 'notes' => 'PS4 Standard'],
            ['name' => 'TV 4', 'console_id' => 2, 'hourly_rate' => 1500, 'notes' => 'PS4 Standard'],
            ['name' => 'TV 5', 'console_id' => 3, 'hourly_rate' => 2000, 'notes' => 'Xbox Series X'],
            ['name' => 'TV 6', 'console_id' => 3, 'hourly_rate' => 2000, 'notes' => 'Xbox Series X'],
            ['name' => 'TV 7', 'console_id' => 4, 'hourly_rate' => 1500, 'notes' => 'Xbox One'],
            ['name' => 'TV 8', 'console_id' => 4, 'hourly_rate' => 1500, 'notes' => 'Xbox One'],
            ['name' => 'TV 9', 'console_id' => 5, 'hourly_rate' => 1000, 'notes' => 'Nintendo Switch'],
            ['name' => 'TV 10', 'console_id' => 5, 'hourly_rate' => 1000, 'notes' => 'Nintendo Switch'],
            ['name' => 'TV 11', 'console_id' => 6, 'hourly_rate' => 3000, 'notes' => 'High-end PC Gaming'],
        ];

        foreach ($seats as $seat) {
            \App\Models\Seat::create($seat);
        }
    }
}
