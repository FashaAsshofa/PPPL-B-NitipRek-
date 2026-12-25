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

// Route Aiman: UC-05 sampai UC-08.

Route::middleware('auth')->group(function () {
    // UC-05
    Route::get('/jastip', [JastipController::class, 'index_timeline'])->name('jastip.index');
    Route::get('/jastip/{id}', [JastipController::class, 'show_timeline'])->whereNumber('id')->name('jastip.show');
        Route::post('/dashboard/pesanan/{id}/selesai', [DashboardJastipController::class, 'tandaiSelesai'])->whereNumber('id')->name('dashboard.selesai');

    // UC-06
    Route::get('/jastip/{id}/kustomisasi', [PesananController::class, 'show_kustomisasi'])->whereNumber('id')->name('pesanan.kustomisasi');
    Route::post('/pesanan', [PesananController::class, 'store_pesanan'])->name('pesanan.store');

    // UC-07
    Route::get('/pesanan/{id}/pembayaran', [PembayaranController::class, 'show_detail_pembayaran'])->whereNumber('id')->name('pembayaran.show');
    Route::get('/pesanan/{id}/bukti', [PembayaranController::class, 'show_pilih_foto'])->whereNumber('id')->name('pembayaran.bukti');
    Route::post('/pesanan/{id}/pembayaran', [PembayaranController::class, 'store_pembayaran'])->whereNumber('id')->name('pembayaran.store');

    // UC-08
    Route::get('/dashboard/jastip/{id}/pembeli', [DashboardJastipController::class, 'index_pembeli'])->whereNumber('id')->name('dashboard.pembeli');
    Route::get('/dashboard/pesanan/{id}/alamat', [DashboardJastipController::class, 'show_alamat'])->whereNumber('id')->name('dashboard.alamat');
});
