<?php

namespace Database\Seeders;

use App\Models\Resep;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Resep::create([
            'title' => 'Mie',
            'content' => 'Cara memasak mie',
            'date' => now()->addDay(),
            'by' => 'Fathia',
         ]);

    }
}
