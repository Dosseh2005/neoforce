<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateEquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EquipmentController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return EquipmentResource::collection(Equipment::orderBy('id')->get());
    }

    public function mine(Request $request): AnonymousResourceCollection
    {
        return EquipmentResource::collection($request->user()->equipment()->orderBy('equipment.id')->get());
    }

    public function update(UpdateEquipmentRequest $request): AnonymousResourceCollection
    {
        $ids = Equipment::whereIn('slug', $request->validated('equipment'))->pluck('id');

        $request->user()->equipment()->sync($ids);

        return $this->mine($request);
    }
}
