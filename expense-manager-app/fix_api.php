<?php
$correct = <<<'PHP'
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

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {

    // User Profile API
    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return response()->json($request->user());
    });

    // Summary API
    Route::get('/summary', [ExpenseController::class, 'summary']);

    // Expense APIs
    Route::apiResource('expenses', ExpenseController::class);

    // Category APIs
    Route::apiResource('categories', CategoryController::class);

    // User APIs
    Route::apiResource('users', UserController::class);

    // Logout API
    Route::post('/logout', [AuthController::class, 'logout']);
});
PHP;

file_put_contents(__DIR__ . '/routes/api.php', $correct);
echo "api.php fixed successfully.\n";
