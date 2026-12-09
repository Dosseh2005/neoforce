<?php

namespace Database\Factories;

use App\Enums\Level;
use App\Models\Exercise;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ExerciseFactory extends Factory
{
    protected $model = Exercise::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'slug' => Str::slug($name),
            'name' => ucfirst($name),
            'difficulty' => fake()->randomElement(Level::cases()),
            'description' => fake()->sentence(),
            'steps' => [fake()->sentence(), fake()->sentence(), fake()->sentence()],
            'tips' => [fake()->sentence()],
            'common_mistakes' => [fake()->sentence()],
        ];
    }
}
