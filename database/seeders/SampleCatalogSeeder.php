<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\PromotionPlan;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'starter' => ['name' => 'Starter', 'amount' => 499],
            'featured' => ['name' => 'Featured', 'amount' => 999],
            'bestseller' => ['name' => 'Bestseller', 'amount' => 1999],
            'spotlight' => ['name' => 'Spotlight', 'amount' => 3999],
        ] as $slug => $plan) {
            PromotionPlan::updateOrCreate(['slug' => $slug], $plan);
        }

        $author = User::firstOrCreate([
            'email' => 'sample.author@example.test',
        ], [
            'name' => 'Sample Author',
            'password' => bin2hex(random_bytes(32)),
            'role' => 'author',
        ]);

        foreach ([
            [
                'title' => 'The Quiet Compass',
                'description' => 'A thoughtful journey about finding direction in unexpected places.',
                'price' => 299,
            ],
            [
                'title' => 'Letters from the Orchard',
                'description' => 'A family story told through notes, memories, and one old orchard.',
                'price' => 349,
            ],
            [
                'title' => 'Beyond the Blue Window',
                'description' => 'A hopeful novel about starting over in a small coastal town.',
                'price' => 399,
            ],
        ] as $book) {
            Book::updateOrCreate([
                'user_id' => $author->id,
                'title' => $book['title'],
            ], [
                ...$book,
                'cover_image_path' => null,
            ]);
        }
    }
}
