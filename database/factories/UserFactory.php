<?php

namespace Database\Factories;

use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'fio' => fake()->name(),
            'birthday' => fake()->date('Y-m-d', '-14 years'),
            'gender_id' => Gender::factory(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= 'password',
        ];
    }
}
