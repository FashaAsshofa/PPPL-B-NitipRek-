<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardJastipController;
use App\Http\Controllers\JastipController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\TemplateJastipController;
use Illuminate\Support\Facades\Route;

// Route Fasha: UC-01 sampai UC-04.

// Tanpa login (UC-01 dan UC-02)
// (route UC-01 dan UC-02 ditambahkan di sini)

// Perlu login (UC-03 dan UC-04)
Route::middleware('auth')->group(function () {
    // (route UC-03 dan UC-04 ditambahkan di sini)
});
