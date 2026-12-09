<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExerciseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $muscles = $this->whenLoaded('muscles');

        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'difficulty' => $this->difficulty->value,
            'image' => [
                'url' => $this->image_url,
                'author' => $this->image_author,
                'license' => $this->image_license,
            ],
            'primary_muscles' => $this->whenLoaded('muscles', fn () => MuscleResource::collection(
                $muscles->filter(fn ($m) => $m->pivot->is_primary)->values()
            )),
            'secondary_muscles' => $this->whenLoaded('muscles', fn () => MuscleResource::collection(
                $muscles->reject(fn ($m) => $m->pivot->is_primary)->values()
            )),
            'equipment' => EquipmentResource::collection($this->whenLoaded('equipment')),
            'body_zones' => BodyZoneResource::collection($this->whenLoaded('bodyZones')),
            $this->mergeWhen($request->routeIs('exercises.show'), fn () => [
                'description' => $this->description,
                'steps' => $this->steps ?? [],
                'tips' => $this->tips ?? [],
                'common_mistakes' => $this->common_mistakes ?? [],
            ]),
        ];
    }
}
