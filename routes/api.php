<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // Logged-in user data
    Route::get('/user', function (Request $request) {

        return response()->json([

            'user' => $request->user(),

        ]);
    });

    // Protected Dashboard API
    Route::get('/dashboard', function () {

        return response()->json([

            'message' => 'Protected Dashboard API',

        ]);
    });

    // Products CRUD API
    Route::apiResource(
        'products',
        ProductController::class
    );
});

// Admin Only API
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    Route::get('/admin-data', function () {

        return response()->json([
            'message' => 'Admin only data',
        ]);
    });
});

// Manager Only API
Route::middleware(['auth:sanctum', 'manager'])->group(function () {

    Route::get('/manager-data', function () {

        return response()->json([
            'message' => 'Manager only data',
        ]);
    });
});
