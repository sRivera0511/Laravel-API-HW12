<?php

use App\Http\Controllers\Api\CharacterController;
use App\Http\Controllers\Api\MovieController;
use Illuminate\Support\Facades\Route;

Route::apiResource('movies', MovieController::class);
Route::apiResource('characters', CharacterController::class);
