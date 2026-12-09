<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\DeleteAccountRequest;
use App\Http\Resources\BodyZoneResource;
use App\Http\Resources\EquipmentResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function export(Request $request): JsonResponse
    {
        $user = $request->user()->load(['profile', 'equipment', 'sensitiveZones']);

        $data = [
            'exported_at' => now()->toIso8601String(),
            'account' => (new UserResource($user))->resolve($request),
            'profile' => $user->profile ? (new ProfileResource($user->profile))->resolve($request) : null,
            'equipment' => EquipmentResource::collection($user->equipment)->resolve($request),
            'sensitive_zones' => BodyZoneResource::collection($user->sensitiveZones)->resolve($request),
        ];

        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename="neoforce-mes-donnees.json"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function destroy(DeleteAccountRequest $request): Response
    {
        $user = $request->user();

        if (! Hash::check($request->validated('password'), $user->password)) {
            throw ValidationException::withMessages(['password' => 'Mot de passe incorrect.']);
        }

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            $user->delete();
        });

        return response()->noContent();
    }
}
