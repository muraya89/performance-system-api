<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimeEntryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/clock-in', [TimeEntryController::class, 'clockIn']);
    Route::post('/clock-out', [TimeEntryController::class, 'clockOut']);
    Route::get('/time-entries', [TimeEntryController::class, 'userTimeEntries']);
    Route::get('/time-entries-all-users/today', [TimeEntryController::class, 'allUserTimeEntries']);
    Route::get('/time-entries/today', [TimeEntryController::class, 'index']);
    Route::get('/employees', [TaskController::class, 'employees']);
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{task}', [TaskController::class, 'update']);
});