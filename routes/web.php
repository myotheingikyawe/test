<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN / REGISTER)
|--------------------------------------------------------------------------
*/

// Register
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/tasks');
});

/*
|--------------------------------------------------------------------------
| TASKS (CRUD + SEARCH + FILTER)
|--------------------------------------------------------------------------
*/
Route::resource('tasks', TaskController::class);

// TOGGLE COMPLETE
Route::get('/task/complete/{id}', [TaskController::class, 'complete'])->name('task.complete');
