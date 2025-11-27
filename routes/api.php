<?php

use App\Interface\Http\Controllers\ProjectController;
use App\Interface\Http\Controllers\ProjectTaskController;
use App\Interface\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('projects')->group(function () {
    Route::get('/', [ProjectController::class, 'index']);
    Route::post('/', [ProjectController::class, 'store']);
    Route::get('{project}', [ProjectController::class, 'show']);
    Route::delete('{project}', [ProjectController::class, 'destroy']);

    Route::get('{project}/tasks', [ProjectTaskController::class, 'index']);
    Route::post('{project}/tasks', [ProjectTaskController::class, 'store']);
});

Route::patch('tasks/{task}', [TaskController::class, 'update']);
