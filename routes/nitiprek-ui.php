<?php

use Illuminate\Support\Facades\Route;

// Setiap screen Figma = satu view Blade. Route di bawah hanya menampilkan view (prototipe UI).

// Pertahankan route '/' milik aplikasi saat menggabungkan file ini.

Route::prefix('pesen-jastip')->group(function () {
    Route::view('/acc', 'pesen-jastip.acc')->name('pesen-jastip.acc');
    Route::view('/bayar-jastip', 'pesen-jastip.bayar-jastip')->name('pesen-jastip.bayar-jastip');
    Route::view('/detail-jastip', 'pesen-jastip.detail-jastip')->name('pesen-jastip.detail-jastip');
    Route::view('/notifikasi', 'pesen-jastip.notifikasi')->name('pesen-jastip.notifikasi');
    Route::view('/popup-bukti-pembayaran', 'pesen-jastip.popup-bukti-pembayaran')->name('pesen-jastip.popup-bukti-pembayaran');
    Route::view('/popup-titip-sekarang', 'pesen-jastip.popup-titip-sekarang')->name('pesen-jastip.popup-titip-sekarang');
    Route::view('/timeline', 'pesen-jastip.timeline')->name('timeline');
    Route::view('/tunggu', 'pesen-jastip.tunggu')->name('pesen-jastip.tunggu');
});

Route::prefix('tambah-jastip')->group(function () {
    Route::view('/popup-galeri-foto', 'tambah-jastip.popup-galeri-foto')->name('tambah-jastip.popup-galeri-foto');
    Route::view('/popup-template', 'tambah-jastip.popup-template')->name('tambah-jastip.popup-template');
    Route::view('/tambah-titip-1-foto', 'tambah-jastip.tambah-titip-1-foto')->name('tambah-jastip.tambah-titip-1-foto');
    Route::view('/tambah-titip-1', 'tambah-jastip.tambah-titip-1')->name('tambah-titip-1');
    Route::view('/tambah-titip-2-qris', 'tambah-jastip.tambah-titip-2-qris')->name('tambah-titip-2-qris');
    Route::view('/tambah-titip-2', 'tambah-jastip.tambah-titip-2')->name('tambah-titip-2');
    Route::view('/tambah-titip-3', 'tambah-jastip.tambah-titip-3')->name('tambah-titip-3');
    Route::view('/tambah-titip', 'tambah-jastip.tambah-titip')->name('tambah-titip');
    Route::view('/timeline-baru', 'tambah-jastip.timeline-baru')->name('tambah-jastip.timeline-baru');
});

Route::prefix('dashboard-jastip')->group(function () {
    Route::view('/chat-inside-pov-seller', 'dashboard-jastip.chat-inside-pov-seller')->name('dashboard-jastip.chat-inside-pov-seller');
    Route::view('/dashboard-jastip', 'dashboard-jastip.dashboard-jastip')->name('dashboard-jastip.dashboard-jastip');
    Route::view('/detail-jastip-calon-pembeli', 'dashboard-jastip.detail-jastip-calon-pembeli')->name('dashboard-jastip.detail-jastip-calon-pembeli');
    Route::view('/detail-jastip-pembeli', 'dashboard-jastip.detail-jastip-pembeli')->name('dashboard-jastip.detail-jastip-pembeli');
    Route::view('/detail-jastip', 'dashboard-jastip.detail-jastip')->name('dashboard-jastip.detail-jastip');
    Route::view('/item-jastip', 'dashboard-jastip.item-jastip')->name('dashboard-jastip.item-jastip');
    Route::view('/peta-pembeli', 'dashboard-jastip.peta-pembeli')->name('dashboard-jastip.peta-pembeli');
    Route::view('/popup-alamat-pembeli-detail-pesanan', 'dashboard-jastip.popup-alamat-pembeli-detail-pesanan')->name('dashboard-jastip.popup-alamat-pembeli-detail-pesanan');
    Route::view('/popup-pembayaran-detail-pesanan', 'dashboard-jastip.popup-pembayaran-detail-pesanan')->name('dashboard-jastip.popup-pembayaran-detail-pesanan');
    Route::view('/template-setting-detail', 'dashboard-jastip.template-setting-detail')->name('template-setting-detail');
    Route::view('/template-setting-tambah', 'dashboard-jastip.template-setting-tambah')->name('template-setting-tambah');
    Route::view('/template-setting', 'dashboard-jastip.template-setting')->name('template-setting');
});

// Pratinjau layar tambahan.
Route::redirect('/ui/login', '/login');
Route::redirect('/ui/daftar', '/register');
Route::redirect('/ui/akun', '/profil');
Route::view('/ui/pengaturan', 'akun.pengaturan');
Route::view('/ui/disimpan', 'pesen-jastip.disimpan');
Route::view('/ui/notifikasi', 'pesen-jastip.daftar-notifikasi');
Route::view('/ui/pesanan', 'pesanan.riwayat');
Route::view('/ui/progres', 'pesanan.progres');
Route::view('/ui/chat', 'chat.daftar');
Route::view('/ui/chat/percakapan', 'chat.percakapan');
