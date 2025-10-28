<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('blogs.index')
        : redirect()->route('login');
});

// Login
Route::get('/login', [AuthController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'store']);

// Register
Route::get('/register', [RegisterController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisterController::class, 'store']);

// Logout
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

// ========================
// Blog Routes (protected)
// ========================
Route::middleware('auth')->group(function () {
    Route::resource('blogs', BlogController::class);
});
