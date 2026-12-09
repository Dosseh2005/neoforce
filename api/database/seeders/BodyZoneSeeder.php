<?php

namespace Database\Seeders;

use App\Models\BodyZone;
use Illuminate\Database\Seeder;

class BodyZoneSeeder extends Seeder
{
    public const ZONES = [
        'neck' => 'Cou',
        'shoulders' => 'Épaules',
        'elbows' => 'Coudes',
        'wrists' => 'Poignets',
        'upper_back' => 'Haut du dos',
        'lower_back' => 'Bas du dos',
        'hips' => 'Hanches',
        'knees' => 'Genoux',
        'ankles' => 'Chevilles',
    ];

    public function run(): void
    {
        foreach (self::ZONES as $slug => $name) {
            BodyZone::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
