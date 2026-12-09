<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public const EQUIPMENT = [
        'bodyweight' => 'Poids du corps',
        'dumbbells' => 'Haltères',
        'barbell' => 'Barre et disques',
        'bench' => 'Banc de musculation',
        'pull_up_bar' => 'Barre de traction',
        'kettlebell' => 'Kettlebell',
        'resistance_bands' => 'Élastiques',
        'cable_machine' => 'Poulie',
        'machines' => 'Machines guidées',
    ];

    public function run(): void
    {
        foreach (self::EQUIPMENT as $slug => $name) {
            Equipment::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
