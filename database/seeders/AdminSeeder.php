<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // админ по умолчанию
        Admin::factory()->create([
            'name' => 'Администратор',
            'email' => 'admin@kinotower.ru',
            'password' => 'admin123',
        ]);
    }
}
