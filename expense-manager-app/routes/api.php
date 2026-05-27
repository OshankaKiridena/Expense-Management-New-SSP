<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

 Route::middleware('auth:sanctum')->group(function () {

    // Expense APIs
    Route::get('/summary', [ExpenseController::class, 'summary']);
    Route::get('/admin/stats', [ExpenseController::class, 'adminStats']);
    Route::apiResource('expenses', ExpenseController::class);

    // Category APIs
    Route::apiResource('categories', CategoryController::class);

    // User APIs
    Route::apiResource('users', UserController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
});



