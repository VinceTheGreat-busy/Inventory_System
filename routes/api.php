<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => response()->json(['message' => 'API is running.']));

// ─── Auth (strict: 5 attempts/min per IP) 
Route::middleware('throttle:auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth:sanctum')->get(
    '/notifications',
    [NotificationController::class, 'index']
);

// ─── Authenticated users (60 req/min) 
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Inventory (read)
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/inventory/{id}', [InventoryController::class, 'show']);

    // Own profile
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/update/{id}', [UserController::class, 'update']);

    // ─── Write operations (20 req/min) 
    Route::middleware('throttle:writes')->group(function () {

        Route::post('/borrow/item', [BorrowController::class, 'borrow']);
        Route::post('/borrow/return', [BorrowController::class, 'return']);

        // ─── Managers + Admins 
        Route::middleware('manager')->group(function () {
            Route::post('/inventory/create_item', [InventoryController::class, 'store']);
            Route::put('/inventory/update_item/{id}', [InventoryController::class, 'update']);
            Route::delete('/inventory/delete_item/{id}', [InventoryController::class, 'destroy']);

            Route::post('/stock/{itemId}/in', [StockController::class, 'stockIn']);
            Route::post('/stock/{itemId}/out', [StockController::class, 'stockOut']);
            Route::get('/stock/{itemId}', [StockController::class, 'history']);

            Route::get('/borrow', [BorrowController::class, 'index']);
            Route::get('/borrow/user/{userId}', [BorrowController::class, 'userHistory']);
        });

        // ─── Admins only 
        Route::middleware('admin')->group(function () {
            Route::get('/admin', [AdminController::class, 'index']);
            Route::get('/admin/{id}', [AdminController::class, 'show']);
            Route::put('/admin/{id}/role', [AdminController::class, 'assignRole']);

            Route::get('/users', [UserController::class, 'index']);
            Route::post('/users', [UserController::class, 'store']);
            Route::delete('/users/{id}', [UserController::class, 'destroy']);
        });
    });
});