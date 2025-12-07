<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobApiController;
use App\Http\Controllers\Api\ApplicationApiController;

// Public endpoint
Route::get('/status', fn() => ['status' => 'API is running']);

// Auth (Public)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes with Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/me', fn(Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    // Jobs CRUD
    Route::get('/jobs', [JobApiController::class, 'index']);
    Route::get('/jobs/{job}', [JobApiController::class, 'show']);
    Route::post('/jobs', [JobApiController::class, 'store']);
    Route::put('/jobs/{job}', [JobApiController::class, 'update']);
    Route::delete('/jobs/{job}', [JobApiController::class, 'destroy']);

    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationApiController::class, 'apply']);
    Route::get('/applications', [ApplicationApiController::class, 'index']);
    Route::get('/applications/{application}', [ApplicationApiController::class, 'show']);
    Route::put('/applications/{application}', [ApplicationApiController::class, 'update']);
    Route::delete('/applications/{application}', [ApplicationApiController::class, 'destroy']);
});