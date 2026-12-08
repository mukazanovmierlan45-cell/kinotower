<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Россия', 'США', 'Великобритания', 'Франция', 'Япония'] as $name) {
            Country::create(['name' => $name]);
        }

        // ещё 5 случайных стран через фабрику
        Country::factory(5)->create();
    }
}
