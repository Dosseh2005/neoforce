<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Exercise\IndexExercisesRequest;
use App\Http\Resources\ExerciseResource;
use App\Http\Resources\MuscleResource;
use App\Models\Exercise;
use App\Models\Muscle;
use App\Services\ExerciseAlternativeService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class ExerciseController extends Controller
{
    public function index(IndexExercisesRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();

        $exercises = Exercise::query()
            ->with(['muscles', 'equipment'])
            ->when($filters['search'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereRaw('LOWER(name) LIKE ?', ['%'.Str::lower($search).'%'])
                        ->orWhere('slug', 'like', '%'.Str::slug($search).'%');
                });
            })
            ->when($filters['muscle'] ?? null, fn ($query, string $muscle) => $query->whereHas(
                'primaryMuscles', fn ($q) => $q->where('slug', $muscle)
            ))
            ->when($filters['equipment'] ?? null, fn ($query, string $equipment) => $query->whereHas(
                'equipment', fn ($q) => $q->where('slug', $equipment)
            ))
            ->when($filters['difficulty'] ?? null, fn ($query, string $difficulty) => $query->where('difficulty', $difficulty))
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 20)
            ->withQueryString();

        return ExerciseResource::collection($exercises);
    }

    public function show(Exercise $exercise): ExerciseResource
    {
        return new ExerciseResource($exercise->load(['muscles', 'equipment', 'bodyZones']));
    }

    public function alternatives(Request $request, Exercise $exercise, ExerciseAlternativeService $service): AnonymousResourceCollection
    {
        return ExerciseResource::collection($service->for($exercise, $request->user()));
    }

    public function muscles(): AnonymousResourceCollection
    {
        return MuscleResource::collection(Muscle::orderBy('id')->get());
    }
}
