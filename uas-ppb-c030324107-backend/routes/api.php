<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Platform Tutorial Pemrograman
|--------------------------------------------------------------------------
| Semua route di sini otomatis mendapat prefix /api
| Auth menggunakan Laravel Sanctum (token-based)
|--------------------------------------------------------------------------
*/

// ─── Public (tanpa auth) ──────────────────────────
Route::post('/login',    [ApiController::class, 'login']);
Route::post('/register', [ApiController::class, 'register']);

// ─── Protected (butuh token Sanctum) ──────────────
Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [ApiController::class, 'logout']);

    // Members CRUD
    Route::get('/members',          [ApiController::class, 'index']);
    Route::get('/members/{id}',     [ApiController::class, 'show']);
    Route::put('/members/{id}',     [ApiController::class, 'updateMember']);
    Route::delete('/members/{id}',  [ApiController::class, 'destroy']);

    // Profile
    Route::get('/profile',  [ApiController::class, 'profile']);
    Route::put('/profile',  [ApiController::class, 'updateProfile']);
});
