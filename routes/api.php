<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\TaskController;

Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){

    Route::post('logout',[AuthController::class,'logout']);

    Route::apiResource('leads',LeadController::class);
    Route::apiResource('tasks',TaskController::class);
});
