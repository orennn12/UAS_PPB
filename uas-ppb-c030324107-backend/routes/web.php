<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── Root redirect ───────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

// ─── Guest routes (belum login) ──────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// ─── Auth routes (sudah login) ───────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil Member
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');

    // Admin: CRUD Member (hanya admin)
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::resource('members', MemberController::class);
    });
});
