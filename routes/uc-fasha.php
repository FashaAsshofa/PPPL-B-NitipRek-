<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JastipController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route Fasha: UC-01 sampai UC-04.

// Tanpa login (UC-01 dan UC-02)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Perlu login (UC-03 dan UC-04)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profil.destroy');
    Route::get('/timeline', [JastipController::class, 'index'])->name('timeline.index');
});
