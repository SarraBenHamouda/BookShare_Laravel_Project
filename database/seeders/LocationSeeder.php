<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first(); // Get first user as owner

        $locations = [
            [
                'user_id' => $user->id,
                'address' => '123 Main Street',
                'city' => 'New York',
                'latitude' => 40.7128,
                'longitude' => -74.0060
            ],
            [
                'user_id' => $user->id,
                'address' => '456 Park Avenue',
                'city' => 'Los Angeles',
                'latitude' => 34.0522,
                'longitude' => -118.2437
            ],
            [
                'user_id' => $user->id,
                'address' => '789 Central Park',
                'city' => 'Chicago',
                'latitude' => 41.8781,
                'longitude' => -87.6298
            ],
            [
                'user_id' => $user->id,
                'address' => '321 Ocean Drive',
                'city' => 'Miami',
                'latitude' => 25.7617,
                'longitude' => -80.1918
            ],
            [
                'user_id' => $user->id,
                'address' => '654 Tech Center',
                'city' => 'San Francisco',
                'latitude' => 37.7749,
                'longitude' => -122.4194
            ]
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
