<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // корневые категории
        $movies = Category::create(['name' => 'Фильмы']);
        $series = Category::create(['name' => 'Сериалы']);

        // подкатегории
        foreach (['Комедия', 'Драма', 'Боевик', 'Фантастика'] as $name) {
            Category::create(['name' => $name, 'parent_id' => $movies->id]);
        }

        // случайные категории через фабрику
        Category::factory(3)->create(['parent_id' => $series->id]);
    }
}
