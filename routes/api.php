<?php

use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\Task\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('projects')->group(function () {
    Route::post('/', [ProjectController::class, 'create']);
    Route::put('/{uuid}', [ProjectController::class, 'update']);
    Route::get('/', [ProjectController::class, 'all']);
    Route::get('/{id}', [ProjectController::class, 'findById']);
});

Route::prefix('tasks')->group(function () {
    Route::post('/', [TaskController::class, 'create']);
    Route::put('/{id}', [TaskController::class, 'update']);
    Route::get('/', [TaskController::class, 'getAll']);
});
