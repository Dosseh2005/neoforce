<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'goal' => $this->goal->value,
            'level' => $this->level->value,
            'sessions_per_week' => $this->sessions_per_week,
            'session_duration_minutes' => $this->session_duration_minutes,
            'birth_date' => $this->birth_date->format('Y-m-d'),
            'age' => $this->age(),
            'weight_kg' => (float) $this->weight_kg,
            'height_cm' => $this->height_cm,
        ];
    }
}
