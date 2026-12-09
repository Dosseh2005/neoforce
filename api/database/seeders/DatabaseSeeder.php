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
        $this->call([EquipmentSeeder::class, BodyZoneSeeder::class, MuscleSeeder::class, ExerciseSeeder::class]);

        User::factory()->admin()->create([
            'first_name' => 'Admin',
            'last_name' => 'NeoForce',
            'email' => 'admin@neoforce.test',
        ]);

        User::factory()->coach()->create([
            'first_name' => 'Karim',
            'last_name' => 'Coach',
            'email' => 'coach@neoforce.test',
        ]);

        User::factory()->create([
            'first_name' => 'Lina',
            'last_name' => 'Martin',
            'email' => 'user@neoforce.test',
        ]);
    }
}
