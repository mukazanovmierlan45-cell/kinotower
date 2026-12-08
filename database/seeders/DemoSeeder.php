<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Демо-данные для проверки админки: фильмы, пользователи, отзывы, оценки.
 * Запуск: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(8)->create();
        $countries = Country::pluck('id');
        $categories = Category::pluck('id');

        $reviews = [
            'Отличный фильм, пересмотрю ещё раз!',
            'Сюжет предсказуемый, но актёры хорошие.',
            'Слишком затянуто, к середине стало скучно.',
            'Лучшее, что я смотрел в этом году.',
            'Неплохо, но книга лучше.',
        ];

        for ($i = 1; $i <= 25; $i++) {
            $film = Film::create([
                'name' => 'Фильм ' . $i . ': ' . fake()->words(2, true),
                'country_id' => $countries->random(),
                'duration' => rand(80, 180),
                'year_of_issue' => rand(1990, (int) date('Y')),
                'age' => collect([0, 6, 12, 16, 18])->random(),
                'link_img' => null,
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/' . rand(100, 99999) . '/',
                'link_video' => 'https://example.com/video/' . $i,
            ]);

            $film->categories()->attach($categories->random(rand(1, 3))->all());

            foreach ($users->random(rand(2, 5)) as $user) {
                Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => rand(1, 10)]);
            }

            foreach ($users->random(rand(0, 3)) as $user) {
                Review::create([
                    'film_id' => $film->id,
                    'user_id' => $user->id,
                    'message' => $reviews[array_rand($reviews)],
                    'is_approved' => rand(0, 1),
                ]);
            }
        }

        // пара удалённых пользователей, чтобы проверить восстановление
        $users->take(2)->each->delete();
    }
}
