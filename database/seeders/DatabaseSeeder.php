<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = config('book-promotions.admin.email');
        $password = config('book-promotions.admin.password');

        if (app()->isProduction() && (! filled($email) || ! filled($password))) {
            throw new RuntimeException('Set BOOK_PROMOTION_ADMIN_EMAIL and BOOK_PROMOTION_ADMIN_PASSWORD before seeding production.');
        }

        User::updateOrCreate([
            'email' => $email ?? 'admin@example.test',
        ], [
            'name' => 'Administrator',
            'password' => $password ?? 'password',
            'role' => 'admin',
        ]);

        $this->call(SampleCatalogSeeder::class);
    }
}
