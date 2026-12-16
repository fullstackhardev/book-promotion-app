<?php

namespace Database\Factories;

use App\Models\PromotionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PromotionPlan>
 */
class PromotionPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => Str::slug(fake()->unique()->words(2, true)),
            'name' => fake()->words(2, true),
            'amount' => fake()->numberBetween(100, 5000),
        ];
    }
}
