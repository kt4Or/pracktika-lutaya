<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BusController;
use App\Http\Controllers\Api\FlightController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Публичные маршруты
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    // 1. Доступно всем (просмотр)
    Route::get('/route', [RouteController::class, 'index']);
    Route::get('/bus', [BusController::class, 'index']);

    // 2. Только для ДИСПЕТЧЕРА (Транспорт)
    Route::middleware('is.dispatcher')->group(function () {
        Route::apiResource('route', RouteController::class)->except(['index', 'show']);
        Route::apiResource('bus', BusController::class)->except(['index', 'show']);
        Route::post('/flight', [FlightController::class, 'store']);
        Route::delete('/flight/{id}', [FlightController::class, 'destroy']);
    });

    // 3. Только для АДМИНИСТРАТОРА (Пользователи)
    Route::middleware('is.admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::patch('/users/{user}/password', [UserController::class, 'changePassword']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
});

