<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Демонстрационные данные. Повторный запуск не создаёт дублей.
 * Пароль всех демо-пользователей: password123
 */
class DemoSeeder extends Seeder
{
    private const FILMS = [
        // name, country, duration, year, age, categories
        ['Интерстеллар', 'США', 169, 2014, 12, ['Фантастика', 'Космос', 'Драма']],
        ['Бегущий по лезвию 2049', 'США', 164, 2017, 16, ['Фантастика', 'Киберпанк']],
        ['Шерлок', 'Великобритания', 90, 2010, 12, ['Триллер', 'Детектив']],
        ['Брат', 'Россия', 100, 1997, 18, ['Боевик', 'Драма']],
        ['Кочевник', 'Казахстан', 112, 2005, 16, ['Драма', 'Боевик']],
        ['Амели', 'Франция', 122, 2001, 16, ['Комедия', 'Мелодрама']],
        ['Унесённые призраками', 'Япония', 125, 2001, 6, ['Мультфильм', 'Аниме']],
        ['Паразиты', 'Южная Корея', 132, 2019, 18, ['Триллер', 'Драма']],
        ['Жизнь других', 'Германия', 137, 2006, 16, ['Драма', 'Триллер']],
        ['Хороший, плохой, злой', 'США', 178, 1966, 16, ['Боевик', 'Вестерн']],
        ['Игра в имитацию', 'Великобритания', 114, 2014, 12, ['Драма', 'Биография']],
        ['Москва слезам не верит', 'Россия', 150, 1979, 12, ['Мелодрама', 'Драма']],
    ];

    private const USERS = [
        ['Иванов Иван', 'ivanov@ivan.kz', '2006-04-15', 1],
        ['Петрова Анна', 'petrova@anna.kz', '1999-09-02', 2],
        ['Сериков Арман', 'serikov@arman.kz', '2001-12-20', 1],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $users = collect(self::USERS)->map(fn ($u) => User::firstOrCreate(
                ['email' => $u[1]],
                ['fio' => $u[0], 'birthday' => $u[2], 'gender_id' => $u[3], 'password' => 'password123'],
            ));

            foreach (self::FILMS as $i => [$name, $country, $duration, $year, $age, $categories]) {
                $film = Film::firstOrCreate(['name' => $name], [
                    'country_id' => Country::where('name', $country)->value('id'),
                    'duration' => $duration,
                    'year_of_issue' => $year,
                    'age' => $age,
                    'link_img' => null,
                    'link_kinopoisk' => null,
                    'link_video' => 'https://example.com/video/film-'.($i + 1).'.mp4',
                ]);

                $film->categories()->syncWithoutDetaching(
                    Category::whereIn('name', $categories)->pluck('id')->all()
                );

                foreach ($users as $j => $user) {
                    // Детерминированные оценки 1..5, чтобы сортировка по рейтингу была наглядной.
                    Rating::firstOrCreate(
                        ['film_id' => $film->id, 'user_id' => $user->id],
                        ['ball' => (($i * 3 + $j * 2) % 5) + 1],
                    );
                }

                Review::firstOrCreate(
                    ['film_id' => $film->id, 'user_id' => $users[$i % $users->count()]->id],
                    ['message' => 'Отличный фильм, рекомендую!', 'is_approved' => $i % 3 === 0 ? 0 : 1],
                );
            }
        });
    }
}
