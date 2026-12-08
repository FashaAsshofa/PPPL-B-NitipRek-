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

// Route Widda: UC-13 sampai UC-16.

Route::middleware('auth')->group(function () {
    // UC-13
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/status/{status}', [PesananController::class, 'filterPesananPerStatus'])->name('pesanan.status');

    // UC-14
    Route::get('/template', [TemplateJastipController::class, 'index'])->name('template.index');
    Route::get('/template/buat', [TemplateJastipController::class, 'tampilkanFormTemplate'])->name('template.create');
    Route::post('/template', [TemplateJastipController::class, 'validasiDataTemplate'])->name('template.store');

    Route::get('/template/{id_template}', [TemplateJastipController::class, 'tampilkanDetailTemplate'])->whereNumber('id_template')->name('template.show');
    Route::get('/template/{id_template}/edit', [TemplateJastipController::class, 'tampilkanFormEdit'])->whereNumber('id_template')->name('template.edit');
    Route::put('/template/{id_template}', [TemplateJastipController::class, 'validasiDataTemplate'])->whereNumber('id_template')->name('template.update');
    Route::delete('/template/{id_template}', [TemplateJastipController::class, 'hapusTemplate'])->whereNumber('id_template')->name('template.destroy');
    // UC-15
    Route::get('/jastip/pembayaran', [JastipController::class, 'tampilkanMetodePembayaran'])->name('jastip.metode');
    Route::get('/jastip/buat', [JastipController::class, 'bukaFormBuatTitipan'])->name('jastip.create');
    Route::get('/jastip/template/{id_template}', [JastipController::class, 'terapkanTemplateJastip'])->whereNumber('id_template')->name('jastip.template');
    Route::post('/jastip/menu', [JastipController::class, 'tambahMenuJastip'])->name('jastip.menu');
    Route::post('/jastip/validasi', [JastipController::class, 'validasiDataPostingan'])->name('jastip.validasi');
    Route::post('/jastip/qris', [JastipController::class, 'unggahQris'])->name('jastip.qris');
    Route::post('/jastip/bank', [JastipController::class, 'tambahBankEwallet'])->name('jastip.bank');
    Route::post('/jastip', [JastipController::class, 'validasiMetodePembayaran'])->name('jastip.store');
    Route::get('/jastip/validasi', [JastipController::class, 'tampilkanMetodePembayaran']);
Route::get('/jastip/qris', [JastipController::class, 'tampilkanMetodePembayaran']);
Route::get('/jastip/bank', [JastipController::class, 'tampilkanMetodePembayaran']);

    // UC-16
    Route::get('/pesanan/{id_pesanan}/bukti-pembayaran', [PembayaranController::class, 'bukaBuktiPembayaran'])->whereNumber('id_pesanan')->name('pembayaran.buka');
    Route::get('/chat/pembeli/{id_pembeli}', [PembayaranController::class, 'hubungiPembeli'])->whereNumber('id_pembeli')->name('pembayaran.hubungi');
    Route::post('/pesanan/{id_pesanan}/verifikasi', [PembayaranController::class, 'verifikasiPembayaran'])->whereNumber('id_pesanan')->name('pembayaran.verifikasi');
    Route::post('/dashboard/jastip/{id_jastip}/tutup', [JastipController::class, 'tutupJastip'])->whereNumber('id_jastip')->name('jastip.tutup');
});
