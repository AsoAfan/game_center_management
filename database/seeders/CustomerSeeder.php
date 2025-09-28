<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            ['name' => 'Ahmed Hassan', 'phone' => '+1234567890', 'email' => 'ahmed@example.com', 'is_vip' => true],
            ['name' => 'Sarah Johnson', 'phone' => '+1234567891', 'email' => 'sarah@example.com', 'is_vip' => false],
            ['name' => 'Mohamed Ali', 'phone' => '+1234567892', 'email' => 'mohamed@example.com', 'is_vip' => true],
            ['name' => 'Emily Davis', 'phone' => '+1234567893', 'email' => 'emily@example.com', 'is_vip' => false],
            ['name' => 'Omar Khalil', 'phone' => '+1234567894', 'email' => 'omar@example.com', 'is_vip' => true],
            ['name' => 'Jessica Wilson', 'phone' => '+1234567895', 'email' => 'jessica@example.com', 'is_vip' => false],
        ];

        foreach ($customers as $customer) {
            \App\Models\Customer::create($customer);
        }
    }
}
