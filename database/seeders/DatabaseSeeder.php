<?php

namespace Database\Seeders;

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

        User::factory()->create([
            'name' => 'admin123',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'role' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'user123',
            'email' => 'user@gmail.com',
            'password' => 'user123',
            'role' => 'user'
        ]);
    }
}
