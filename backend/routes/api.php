<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
    });

    // User properties
    Route::get('/my-properties', [PropertyController::class, 'myProperties']);

    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin/properties', [PropertyController::class, 'adminIndex']);
        Route::patch('/admin/properties/{id}/approval', [PropertyController::class, 'updateApproval']);
    });
});

// Public property routes
Route::apiResource('properties', PropertyController::class)->only(['index', 'show']);

// Protected property routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('properties', PropertyController::class)->except(['index', 'show']);
});

// Category routes (public)
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{id}', [CategoryController::class, 'show']);
    Route::get('/{id}/subcategories', [CategoryController::class, 'subcategories']);
});

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is working',
        'timestamp' => now()
    ]);
});
