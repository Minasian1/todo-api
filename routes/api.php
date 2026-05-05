<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// This handles all 5 required operations: index, store, show, update, and destroy
Route::apiResource('tasks', TaskController::class);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
