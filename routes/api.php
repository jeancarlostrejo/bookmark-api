<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Routes for authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Routes for password reset
Route::post('/forgot-password', [PasswordResetController::class, 'forgotPassword'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);

// Bookmarks routes for authenticated users only
Route::prefix('bookmarks')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [BookmarkController::class, 'index']);
    Route::post('/', [BookmarkController::class, 'store']);
    Route::get('/{bookmark}', [BookmarkController::class, 'show']);
    Route::patch('/{bookmark}', [BookmarkController::class, 'update']);
    Route::delete('/{bookmark}', [BookmarkController::class, 'destroy']);
});
