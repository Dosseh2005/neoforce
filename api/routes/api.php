<?php

use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BodyZoneController;
use App\Http\Controllers\Api\V1\EquipmentController;
use App\Http\Controllers\Api\V1\ExerciseController;
use App\Http\Controllers\Api\V1\PasswordResetController;
use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/forgot-password', [PasswordResetController::class, 'forgot'])->middleware('throttle:5,1');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/equipment', [EquipmentController::class, 'index']);
        Route::get('/body-zones', [BodyZoneController::class, 'index']);
        Route::get('/muscles', [ExerciseController::class, 'muscles']);
        Route::get('/exercises', [ExerciseController::class, 'index']);
        Route::get('/exercises/{exercise:slug}', [ExerciseController::class, 'show'])->name('exercises.show');
        Route::get('/exercises/{exercise:slug}/alternatives', [ExerciseController::class, 'alternatives']);
        Route::get('/account/export', [AccountController::class, 'export']);
        Route::delete('/account', [AccountController::class, 'destroy'])->middleware(['role:user,coach', 'throttle:5,1']);

        Route::middleware('role:user')->group(function () {
            Route::post('/onboarding', [ProfileController::class, 'store']);
            Route::get('/profile', [ProfileController::class, 'show']);
            Route::patch('/profile', [ProfileController::class, 'update']);
            Route::get('/profile/equipment', [EquipmentController::class, 'mine']);
            Route::put('/profile/equipment', [EquipmentController::class, 'update']);
            Route::get('/profile/sensitive-zones', [BodyZoneController::class, 'mine']);
            Route::put('/profile/sensitive-zones', [BodyZoneController::class, 'update']);
        });
    });
});
