<?php
// database/seeders/MeetupSeeder.php

namespace Database\Seeders;

use App\Models\Meetup;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MeetupSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(5)->get();
        $locations = Location::take(3)->get();

        $meetups = [
            [
                'name' => 'BookTok Community Meetup',
                'description' => 'Join fellow BookTok enthusiasts to discuss trending books, share recommendations, and connect with local readers.',
                'datetime' => Carbon::now()->addDays(7),
                'max_participants' => 20,
            ],
            [
                'name' => 'Sci-Fi & Fantasy Book Club',
                'description' => 'Monthly gathering for sci-fi and fantasy lovers. This month we\'re discussing "Project Hail Mary" by Andy Weir.',
                'datetime' => Carbon::now()->addDays(14),
                'max_participants' => 15,
            ],
            [
                'name' => 'Classic Literature Exchange',
                'description' => 'Bring your classic books to exchange and discuss timeless literature with fellow enthusiasts.',
                'datetime' => Carbon::now()->addDays(3),
                'max_participants' => 12,
            ],
            [
                'name' => 'Mystery & Thriller Night',
                'description' => 'An evening dedicated to mystery and thriller books. Share your favorite plot twists and detective stories.',
                'datetime' => Carbon::now()->addDays(10),
                'max_participants' => 18,
            ],
            [
                'name' => 'Young Adult Book Swap',
                'description' => 'Perfect for YA readers! Bring books to swap and meet fellow young adult fiction fans.',
                'datetime' => Carbon::now()->addDays(5),
                'max_participants' => 25,
            ],
        ];

        foreach ($meetups as $meetupData) {
            Meetup::create([
                'organizer_id' => $users->random()->id,
                'location_id' => $locations->random()->id,
                'name' => $meetupData['name'],
                'description' => $meetupData['description'],
                'datetime' => $meetupData['datetime'],
                'max_participants' => $meetupData['max_participants'],
                'status' => 'upcoming',
            ]);
        }
    }
}
