<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Promotion>
 */
class PromotionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'book_title' => fake()->sentence(3),
            'plan_id' => 'starter',
            'plan_name' => 'Starter',
            'amount' => 499,
            'status' => 'pending',
        ];
    }
}
