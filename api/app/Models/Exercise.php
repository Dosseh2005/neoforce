<?php

namespace App\Models;

use App\Enums\Level;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'slug',
    'name',
    'difficulty',
    'description',
    'steps',
    'tips',
    'common_mistakes',
    'image_url',
    'image_author',
    'image_license',
    'source',
    'source_id',
])]
class Exercise extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'difficulty' => Level::class,
            'steps' => 'array',
            'tips' => 'array',
            'common_mistakes' => 'array',
        ];
    }

    public function muscles(): BelongsToMany
    {
        return $this->belongsToMany(Muscle::class)->withPivot('is_primary');
    }

    public function primaryMuscles(): BelongsToMany
    {
        return $this->muscles()->wherePivot('is_primary', true);
    }

    public function secondaryMuscles(): BelongsToMany
    {
        return $this->muscles()->wherePivot('is_primary', false);
    }

    public function equipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'exercise_equipment');
    }

    public function bodyZones(): BelongsToMany
    {
        return $this->belongsToMany(BodyZone::class, 'exercise_body_zone');
    }
}
