<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([1 => 'Мужской', 2 => 'Женский'] as $id => $name) {
            DB::table('genders')->updateOrInsert(['id' => $id], ['name' => $name]);
        }
    }
}
