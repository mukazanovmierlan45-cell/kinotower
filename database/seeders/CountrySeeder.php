<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['США', 'Великобритания', 'Россия', 'Казахстан', 'Франция', 'Япония', 'Южная Корея', 'Германия'] as $name) {
            Country::firstOrCreate(['name' => $name]);
        }
    }
}
