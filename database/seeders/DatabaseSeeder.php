<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test Student',
            'email' => 'student@easyskills.com',
            'role' => 'student',
            'password' => bcrypt('12345678'),
        ]);

        User::factory()->create([
            'name' => 'Test Teacher',
            'email' => 'teacher@easyskills.com',
            'role' => 'teacher',
            'password' => bcrypt('12345678'),
        ]);

        $this->call([
            CourseSeeder::class,
        ]);
    }
}
