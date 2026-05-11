<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\PetApiController;
use App\Http\Controllers\Api\V1\FavoriteApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login']);

    Route::get('/pets', [PetApiController::class, 'index']);
    Route::get('/pets/{pet}', [PetApiController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me']);
        Route::post('/logout', [AuthApiController::class, 'logout']);

        Route::post('/pets', [PetApiController::class, 'store'])
            ->middleware('ability:admin,shelter,pets:create');

        Route::put('/pets/{pet}', [PetApiController::class, 'update'])
            ->middleware('ability:admin,shelter,pets:update');

        Route::patch('/pets/{pet}', [PetApiController::class, 'update'])
            ->middleware('ability:admin,shelter,pets:update');

        Route::delete('/pets/{pet}', [PetApiController::class, 'destroy'])
            ->middleware('ability:admin,shelter,pets:delete');

        Route::get('/favorites', [FavoriteApiController::class, 'index'])
            ->middleware('ability:admin,user,favorites:manage');

        Route::post('/pets/{pet}/favorite', [FavoriteApiController::class, 'toggle'])
            ->middleware('ability:admin,user,favorites:manage');
    });
});