<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\AuthenticateWithApiToken;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Middleware SECTION
Route::middleware([AuthenticateWithApiToken::class])->group(function () {
  Route::get('/tasks', [TaskController::class, 'index']);
  Route::post('/tasks', [TaskController::class, 'store']);
  Route::get('/tasks/{task}', [TaskController::class, 'show']);
  Route::put('/tasks/{task}', [TaskController::class, 'update']);
  Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
});
