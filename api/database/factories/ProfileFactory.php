<?php

namespace Database\Factories;

use App\Enums\Goal;
use App\Enums\Level;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'goal' => fake()->randomElement(Goal::cases()),
            'level' => fake()->randomElement(Level::cases()),
            'sessions_per_week' => fake()->numberBetween(2, 6),
            'session_duration_minutes' => fake()->randomElement([30, 45, 60, 90]),
            'birth_date' => fake()->dateTimeBetween('-50 years', '-18 years')->format('Y-m-d'),
            'weight_kg' => fake()->randomFloat(1, 50, 110),
            'height_cm' => fake()->numberBetween(155, 200),
        ];
    }
}
