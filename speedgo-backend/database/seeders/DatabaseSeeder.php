<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Clear existing users to avoid conflicts
        User::where('email', 'like', '%@speedgo.com')->delete();
        User::where('phone', 'in', ['70000001', '70000002', '70000003', '70000004'])->delete();

        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@speedgo.com',
            'phone' => '70000001', // Fake number for testing
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
        User::create([
            'name' => 'Test Driver',
            'email' => 'driver@speedgo.com',
            'phone' => '70000002', // Fake number for testing
            'password' => Hash::make('password'),
            'role' => 'driver',
            'latitude' => 0.0,
            'longitude' => 0.0,
        ]);
        User::create([
            'name' => 'Driver Two',
            'email' => 'driver2@speedgo.com',
            'phone' => '70000003',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'latitude' => 0.0,
            'longitude' => 0.0,
        ]);
        User::create([
            'name' => 'Driver Three',
            'email' => 'driver3@speedgo.com',
            'phone' => '70000004',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'latitude' => 0.0,
            'longitude' => 0.0,
        ]);
    }
}
