<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $this->call(AuthTableSeeder::class);

        Schema::enableForeignKeyConstraints();

        $this->call([
            //existing seeders
            LocationSeeder::class,
            MeetupPermissionsSeeder::class,
            MeetupSeeder::class,

            // New seeders from other branches
            BookSeeder::class,
            // WishlistSeeder::class, // If they created one
            // ExchangeSeeder::class,  // If they created one
            // BorrowRequestSeeder::class, // If they created one
        ]);

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
