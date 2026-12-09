<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\StoreProfileRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function store(StoreProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->profile()->exists()) {
            abort(409, 'Le profil existe déjà. Modifiez-le avec PATCH /api/v1/profile.');
        }

        $profile = $user->profile()->create($request->validated());

        return (new ProfileResource($profile))->response()->setStatusCode(201);
    }

    public function show(Request $request): ProfileResource
    {
        return new ProfileResource($this->profileOf($request->user()));
    }

    public function update(UpdateProfileRequest $request): ProfileResource
    {
        $profile = $this->profileOf($request->user());

        $profile->update($request->validated());

        return new ProfileResource($profile);
    }

    private function profileOf(User $user): Profile
    {
        return $user->profile ?? abort(404, "Profil introuvable. Terminez d'abord l'onboarding.");
    }
}
