<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardJastipController;
use App\Http\Controllers\JastipController;
use App\Http\Controllers\LokasiPengantaranController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\TemplateJastipController;
use Illuminate\Support\Facades\Route;

// Route Anggi: UC-09 sampai UC-12.

Route::middleware('auth')->group(function () {
    // UC-09
    // 2.1: Panggil Method Dashboard Jastip ke Server
    Route::get('/dashboard/jastip', [JastipController::class, 'getJastipSaya'])->name('dashboard.jastip');

    // UC-10
    // 2.1: Panggil Method Lihat Detail ke Server
    Route::get('/pesanan/{id_pesanan}/progres', [PesananController::class, 'getStatusProgress'])->whereNumber('id_pesanan')->name('pesanan.progres');
    // 3.1: Panggil method popup Rating ke Server
    Route::get('/rating/popup', [RatingController::class, 'tampilPopupRating'])->name('rating.popup');
    // 4.1: Panggil Method Simpan Rating ke Server
    Route::post('/pesanan/{id_pesanan}/rating', [RatingController::class, 'simpanRating'])->whereNumber('id_pesanan')->name('rating.store');

    Route::post('/pesanan/{id_pesanan}/batal', [PesananController::class, 'batalkanPesanan'])->whereNumber('id_pesanan')->name('pesanan.batal');
    Route::post('/pesanan/{id}/lokasi', [LokasiPengantaranController::class, 'simpan'])
        ->whereNumber('id')->middleware('throttle:60,1')->name('pesanan.lokasi');
    Route::get('/pesanan/{id}/lokasi', [LokasiPengantaranController::class, 'baca'])
        ->whereNumber('id')->middleware('throttle:120,1')->name('pesanan.lokasi.baca');
    // UC-11
    // 1.1: Panggil Method Detail Jastip ke Server
    Route::get('/dashboard/jastip/{id_jastip}/calon-pembeli', [PesananController::class, 'getCalonPembeli'])->whereNumber('id_jastip')->name('dashboard.calon-pembeli');

    // UC-12
    // 1.1: Panggil Method Info Jastip ke Server
    Route::get('/dashboard/jastip/{id_jastip}/detail', [JastipController::class, 'getDetailJastip'])->whereNumber('id_jastip')->name('dashboard.detail');
});
