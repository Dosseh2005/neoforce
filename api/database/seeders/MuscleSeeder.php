<?php

namespace Database\Seeders;

use App\Models\Muscle;
use Illuminate\Database\Seeder;

class MuscleSeeder extends Seeder
{
    public const MUSCLES = [
        'chest' => 'Pectoraux',
        'back' => 'Dos',
        'traps' => 'Trapèzes',
        'shoulders' => 'Épaules',
        'biceps' => 'Biceps',
        'triceps' => 'Triceps',
        'forearms' => 'Avant-bras',
        'abs' => 'Abdominaux',
        'quadriceps' => 'Quadriceps',
        'hamstrings' => 'Ischio-jambiers',
        'glutes' => 'Fessiers',
        'calves' => 'Mollets',
    ];

    public function run(): void
    {
        foreach (self::MUSCLES as $slug => $name) {
            Muscle::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
