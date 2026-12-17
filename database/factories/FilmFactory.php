<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Film> */
class FilmFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => rtrim(fake()->unique()->sentence(3), '.'),
            'country_id' => Country::factory(),
            'duration' => fake()->numberBetween(70, 200),
            'year_of_issue' => fake()->numberBetween(1970, 2026),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => null,
            'link_kinopoisk' => null,
            'link_video' => 'https://example.com/video/'.fake()->uuid().'.mp4',
        ];
    }
}
