<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'login' => 'admin',
            'fullname' => 'admin',
            'phone' => 'adminadmin',
            'email' => 'admin',
            'role' => 'admin',
            'password' => 'admin',
        ]);
        Category::create([
            'name' => 'Шаурма',
        ]);
        Category::create([
            'name' => 'Салаты',
        ]);
        Category::create([
            'name' => 'Напитки',
        ]);
    }
}
