<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'description' => 'A classic novel of the Jazz Age, exploring themes of idealism, resistance to change, social upheaval, and excess.',
                'cover_image' => 'covers/great-gatsby.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'The pursuit of the American Dream can lead to tragedy when driven by materialism.',
                'available' => true,
                'quantity' => 3,
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'description' => 'A gripping story of racial injustice and the loss of innocence in the American South.',
                'cover_image' => 'covers/mockingbird.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'Courage is not a man with a gun in his hand, but fighting for what is right regardless of winning or losing.',
                'available' => true,
                'quantity' => 2,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'description' => 'A dystopian social science fiction novel about totalitarian control and thought manipulation.',
                'cover_image' => 'covers/1984.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'The danger of totalitarianism and the importance of preserving truth and individual freedom.',
                'available' => true,
                'quantity' => 4,
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'description' => 'A romantic novel that critiques the British landed gentry at the end of the 18th century.',
                'cover_image' => 'covers/pride-prejudice.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'First impressions can be deceiving, and true love requires understanding and personal growth.',
                'available' => true,
                'quantity' => 1,
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'description' => 'A controversial novel following teenage protagonist Holden Caulfield as he navigates adolescence in New York City.',
                'cover_image' => 'covers/catcher-rye.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'The pain of growing up and the struggle to maintain innocence in a corrupt world.',
                'available' => true,
                'quantity' => 2,
            ],
            [
                'title' => 'Harry Potter and the Sorcerer\'s Stone',
                'author' => 'J.K. Rowling',
                'description' => 'The first book in the Harry Potter series, following a young wizard\'s first year at Hogwarts School of Witchcraft and Wizardry.',
                'cover_image' => 'covers/harry-potter.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'Friendship, courage, and the importance of standing up against evil.',
                'available' => true,
                'quantity' => 5,
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'description' => 'A fantasy novel about the adventures of hobbit Bilbo Baggins in Middle-earth.',
                'cover_image' => 'covers/hobbit.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'Even the smallest person can change the course of the future.',
                'available' => true,
                'quantity' => 3,
            ],
            [
                'title' => 'The Alchemist',
                'author' => 'Paulo Coelho',
                'description' => 'A philosophical book that follows a young Andalusian shepherd in his journey to Egypt.',
                'cover_image' => 'covers/alchemist.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'Follow your dreams and listen to your heart.',
                'available' => true,
                'quantity' => 4,
            ],
            [
                'title' => 'The Little Prince',
                'author' => 'Antoine de Saint-Exupéry',
                'description' => 'A poetic tale about a young prince who visits various planets in space.',
                'cover_image' => 'covers/little-prince.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'What is essential is invisible to the eye.',
                'available' => false, // Temporarily unavailable
                'quantity' => 0,
            ],
            [
                'title' => 'The Lord of the Rings',
                'author' => 'J.R.R. Tolkien',
                'description' => 'An epic high fantasy novel about the quest to destroy the One Ring.',
                'cover_image' => 'covers/lotr.jpg',
                'video_url' => null,
                'pdf_file' => null,
                'moral' => 'Even the smallest acts of kindness and courage can change the world.',
                'available' => true,
                'quantity' => 2,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        $this->command->info('Books seeded successfully!');
    }
}