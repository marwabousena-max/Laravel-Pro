<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $shelter = User::factory()->create([
            'name' => 'Happy Shelter',
            'email' => 'shelter@example.com',
            'password' => Hash::make('password'),
            'role' => 'shelter',
            'shelter_name' => 'Happy Shelter',
        ]);

        User::factory()->create([
            'name' => 'Normal User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        Pet::create([
            'name' => 'Buddy',
            'type' => 'Dog',
            'age' => 3,
            'description' => 'Friendly dog waiting for a warm home.',
            'status' => 'available',
            'shelter_id' => $shelter->id,
        ]);

        Pet::create([
            'name' => 'Milo',
            'type' => 'Cat',
            'age' => 2,
            'description' => 'Calm cat that loves quiet families.',
            'status' => 'available',
            'shelter_id' => $shelter->id,
        ]);
    }
}
