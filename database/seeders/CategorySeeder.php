<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /** Родительский жанр => поджанры. */
    private const TREE = [
        'Фантастика' => ['Киберпанк', 'Космос'],
        'Боевик' => ['Вестерн'],
        'Драма' => ['Мелодрама', 'Биография'],
        'Комедия' => [],
        'Триллер' => ['Детектив'],
        'Мультфильм' => ['Аниме'],
    ];

    public function run(): void
    {
        foreach (self::TREE as $parentName => $children) {
            $parent = Category::firstOrCreate(['name' => $parentName, 'parent_id' => null]);

            foreach ($children as $childName) {
                Category::firstOrCreate(['name' => $childName, 'parent_id' => $parent->id]);
            }
        }
    }
}
