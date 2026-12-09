<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ExerciseAlternativeService
{
    public function for(Exercise $exercise, User $user, int $limit = 5): Collection
    {
        $muscles = $exercise->primaryMuscles()->pluck('muscles.id');

        $available = $user->equipment()->pluck('equipment.id')
            ->push(Equipment::where('slug', 'bodyweight')->value('id'))
            ->filter()
            ->unique();

        $sensitive = $user->sensitiveZones()->pluck('body_zones.id');

        return Exercise::query()
            ->whereKeyNot($exercise->getKey())
            ->whereHas('primaryMuscles', fn ($q) => $q->whereIn('muscles.id', $muscles))
            ->whereDoesntHave('equipment', fn ($q) => $q->whereNotIn('equipment.id', $available))
            ->when($sensitive->isNotEmpty(), fn ($query) => $query->whereDoesntHave(
                'bodyZones', fn ($q) => $q->whereIn('body_zones.id', $sensitive)
            ))
            ->withCount(['primaryMuscles as shared_muscles_count' => fn ($q) => $q->whereIn('muscles.id', $muscles)])
            ->with(['muscles', 'equipment'])
            ->orderByDesc('shared_muscles_count')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }
}
