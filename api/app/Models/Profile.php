<?php

namespace App\Models;

use App\Enums\Goal;
use App\Enums\Level;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'goal',
    'level',
    'sessions_per_week',
    'session_duration_minutes',
    'birth_date',
    'weight_kg',
    'height_cm',
])]
class Profile extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'goal' => Goal::class,
            'level' => Level::class,
            'sessions_per_week' => 'integer',
            'session_duration_minutes' => 'integer',
            'birth_date' => 'date',
            'weight_kg' => 'decimal:1',
            'height_cm' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function age(): int
    {
        return $this->birth_date->age;
    }
}
