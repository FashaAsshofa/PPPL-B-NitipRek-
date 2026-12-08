<?php

use Illuminate\Support\Facades\Route;

// Setiap screen Figma = satu view Blade. Route di bawah hanya menampilkan view (prototipe UI).
// Halaman yang sudah tersambung database dialihkan (redirect) ke route aslinya.
// Nama route tetap dipertahankan supaya link lama tidak rusak.

// Pertahankan route '/' milik aplikasi saat menggabungkan file ini.

Route::prefix('pesen-jastip')->group(function () {
    Route::view('/acc', 'pesen-jastip.acc')->name('pesen-jastip.acc');
    Route::redirect('/bayar-jastip', '/pesanan')->name('pesen-jastip.bayar-jastip');
    Route::redirect('/detail-jastip', '/timeline')->name('pesen-jastip.detail-jastip');
    Route::view('/notifikasi', 'pesen-jastip.notifikasi')->name('pesen-jastip.notifikasi');
    Route::redirect('/popup-bukti-pembayaran', '/pesanan')->name('pesen-jastip.popup-bukti-pembayaran');
    Route::redirect('/popup-titip-sekarang', '/timeline')->name('pesen-jastip.popup-titip-sekarang');
    Route::redirect('/timeline', '/timeline')->name('timeline');
    Route::view('/tunggu', 'pesen-jastip.tunggu')->name('pesen-jastip.tunggu');
});

Route::prefix('tambah-jastip')->group(function () {
    Route::view('/popup-galeri-foto', 'tambah-jastip.popup-galeri-foto')->name('tambah-jastip.popup-galeri-foto');
    Route::view('/popup-template', 'tambah-jastip.popup-template')->name('tambah-jastip.popup-template');
    Route::view('/tambah-titip-1-foto', 'tambah-jastip.tambah-titip-1-foto')->name('tambah-jastip.tambah-titip-1-foto');
    Route::redirect('/tambah-titip-1', '/jastip/buat')->name('tambah-titip-1');
    Route::view('/tambah-titip-2-qris', 'tambah-jastip.tambah-titip-2-qris')->name('tambah-titip-2-qris');
    Route::redirect('/tambah-titip-2', '/jastip/buat')->name('tambah-titip-2');
    Route::view('/tambah-titip-3', 'tambah-jastip.tambah-titip-3')->name('tambah-titip-3');
    Route::redirect('/tambah-titip', '/jastip/buat')->name('tambah-titip');
    Route::view('/timeline-baru', 'tambah-jastip.timeline-baru')->name('tambah-jastip.timeline-baru');
});

Route::prefix('dashboard-jastip')->group(function () {
    Route::view('/chat-inside-pov-seller', 'dashboard-jastip.chat-inside-pov-seller')->name('dashboard-jastip.chat-inside-pov-seller');
    Route::redirect('/dashboard-jastip', '/dashboard/jastip')->name('dashboard-jastip.dashboard-jastip');
    Route::redirect('/detail-jastip-calon-pembeli', '/dashboard/jastip')->name('dashboard-jastip.detail-jastip-calon-pembeli');
    Route::redirect('/detail-jastip-pembeli', '/dashboard/jastip')->name('dashboard-jastip.detail-jastip-pembeli');
    Route::redirect('/detail-jastip', '/dashboard/jastip')->name('dashboard-jastip.detail-jastip');
    Route::view('/item-jastip', 'dashboard-jastip.item-jastip')->name('dashboard-jastip.item-jastip');
    Route::view('/peta-pembeli', 'dashboard-jastip.peta-pembeli')->name('dashboard-jastip.peta-pembeli');
    Route::view('/popup-alamat-pembeli-detail-pesanan', 'dashboard-jastip.popup-alamat-pembeli-detail-pesanan')->name('dashboard-jastip.popup-alamat-pembeli-detail-pesanan');
    Route::redirect('/popup-pembayaran-detail-pesanan', '/dashboard/jastip')->name('dashboard-jastip.popup-pembayaran-detail-pesanan');
    Route::view('/template-setting-detail', 'dashboard-jastip.template-setting-detail')->name('template-setting-detail');
    Route::redirect('/template-setting-tambah', '/template/buat')->name('template-setting-tambah');
    Route::redirect('/template-setting', '/template')->name('template-setting');
});

// Pratinjau layar tambahan.
Route::redirect('/ui/login', '/login');
Route::redirect('/ui/daftar', '/register');
Route::redirect('/ui/akun', '/profil');
Route::view('/ui/pengaturan', 'akun.pengaturan');
Route::view('/ui/disimpan', 'pesen-jastip.disimpan');
Route::view('/ui/notifikasi', 'pesen-jastip.daftar-notifikasi');
Route::redirect('/ui/pesanan', '/pesanan');
Route::redirect('/ui/progres', '/pesanan');
Route::view('/ui/chat', 'chat.daftar');
Route::view('/ui/chat/percakapan', 'chat.percakapan');