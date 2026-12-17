<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Review> */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'film_id' => Film::factory(),
            'user_id' => User::factory(),
            'message' => fake()->sentence(8),
            'is_approved' => 0,
        ];
    }

    public function approved(): static
    {
        return $this->state(['is_approved' => 1]);
    }
}
