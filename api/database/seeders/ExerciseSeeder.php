<?php

namespace Database\Seeders;

use App\Models\BodyZone;
use App\Models\Equipment;
use App\Models\Exercise;
use App\Models\Muscle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExerciseSeeder extends Seeder
{
    public const FILE = 'data/exercises.json';

    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path(self::FILE)), true, flags: JSON_THROW_ON_ERROR);

        $muscles = Muscle::pluck('id', 'slug');
        $equipment = Equipment::pluck('id', 'slug');
        $zones = BodyZone::pluck('id', 'slug');

        DB::transaction(function () use ($data, $muscles, $equipment, $zones) {
            foreach ($data as $item) {
                $exercise = Exercise::updateOrCreate(
                    ['source' => $item['source'], 'source_id' => $item['source_id']],
                    collect($item)->only([
                        'slug', 'name', 'difficulty', 'description', 'steps', 'tips',
                        'common_mistakes', 'image_url', 'image_author', 'image_license',
                    ])->all(),
                );

                $links = [];
                foreach ($item['muscles']['primary'] as $slug) {
                    $links[$muscles[$slug]] = ['is_primary' => true];
                }
                foreach ($item['muscles']['secondary'] as $slug) {
                    $links[$muscles[$slug]] ??= ['is_primary' => false];
                }

                $exercise->muscles()->sync($links);
                $exercise->equipment()->sync(collect($item['equipment'])->map(fn ($s) => $equipment[$s]));
                $exercise->bodyZones()->sync(collect($item['body_zones'])->map(fn ($s) => $zones[$s]));
            }
        });
    }
}
