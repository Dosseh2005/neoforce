<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateSensitiveZonesRequest;
use App\Http\Resources\BodyZoneResource;
use App\Models\BodyZone;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BodyZoneController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return BodyZoneResource::collection(BodyZone::orderBy('id')->get());
    }

    public function mine(Request $request): AnonymousResourceCollection
    {
        return BodyZoneResource::collection($request->user()->sensitiveZones()->orderBy('body_zones.id')->get());
    }

    public function update(UpdateSensitiveZonesRequest $request): AnonymousResourceCollection
    {
        $ids = BodyZone::whereIn('slug', $request->validated('zones'))->pluck('id');

        $request->user()->sensitiveZones()->sync($ids);

        return $this->mine($request);
    }
}
