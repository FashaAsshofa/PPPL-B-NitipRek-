<?php

use Illuminate\Support\Facades\Route;

// Alamat prototipe lama. Layar yang sudah memakai data asli diarahkan ke route controller-nya.

// Pertahankan route '/' milik aplikasi saat menggabungkan file ini.

Route::prefix('pesen-jastip')->group(function () {
    Route::view('/acc', 'pesen-jastip.acc')->name('pesen-jastip.acc');
    Route::redirect('/bayar-jastip', '/pesanan')->name('pesen-jastip.bayar-jastip');
    Route::redirect('/detail-jastip', '/timeline')->name('pesen-jastip.detail-jastip');
    Route::view('/notifikasi', 'pesen-jastip.notifikasi')->name('pesen-jastip.notifikasi');
    Route::redirect('/popup-bukti-pembayaran', '/pesanan')->name('pesen-jastip.popup-bukti-pembayaran');
    Route::redirect('/popup-titip-sekarang', '/timeline')->name('pesen-jastip.popup-titip-sekarang');
    Route::redirect('/timeline', '/timeline')->name('timeline');
    Route::get('/tunggu', function () {
        $pesanan = auth()->user()?->pesanan()->find((int) session('pesanan_tunggu'));

        // Begitu jastiper memverifikasi, layar ini otomatis berganti ke "Jastip Di ACC!".
        return view(in_array($pesanan?->status, ['diproses', 'diantar', 'selesai']) ? 'pesen-jastip.acc' : 'pesen-jastip.tunggu', ['pesanan' => $pesanan]);
    })->name('pesen-jastip.tunggu');
});

Route::prefix('tambah-jastip')->group(function () {
    Route::redirect('/popup-galeri-foto', '/jastip/buat')->name('tambah-jastip.popup-galeri-foto');
    Route::redirect('/popup-template', '/jastip/buat')->name('tambah-jastip.popup-template');
    Route::redirect('/tambah-titip-1-foto', '/jastip/buat')->name('tambah-jastip.tambah-titip-1-foto');
    Route::redirect('/tambah-titip-1', '/jastip/buat')->name('tambah-titip-1');
    Route::redirect('/tambah-titip-2-qris', '/jastip/pembayaran')->name('tambah-titip-2-qris');
    Route::redirect('/tambah-titip-2', '/jastip/pembayaran')->name('tambah-titip-2');
    Route::view('/tambah-titip-3', 'tambah-jastip.tambah-titip-3')->name('tambah-titip-3');
    Route::redirect('/tambah-titip', '/jastip/buat')->name('tambah-titip');
    Route::redirect('/timeline-baru', '/timeline')->name('tambah-jastip.timeline-baru');
});

Route::prefix('dashboard-jastip')->group(function () {
    Route::redirect('/chat-inside-pov-seller', '/dashboard/jastip')->name('dashboard-jastip.chat-inside-pov-seller');
    Route::redirect('/dashboard-jastip', '/dashboard/jastip')->name('dashboard-jastip.dashboard-jastip');
    Route::redirect('/detail-jastip-calon-pembeli', '/dashboard/jastip')->name('dashboard-jastip.detail-jastip-calon-pembeli');
    Route::redirect('/detail-jastip-pembeli', '/dashboard/jastip')->name('dashboard-jastip.detail-jastip-pembeli');
    Route::redirect('/detail-jastip', '/dashboard/jastip')->name('dashboard-jastip.detail-jastip');
    Route::view('/item-jastip', 'dashboard-jastip.item-jastip')->name('dashboard-jastip.item-jastip');
    Route::view('/peta-pembeli', 'dashboard-jastip.peta-pembeli')->name('dashboard-jastip.peta-pembeli');
    Route::redirect('/popup-alamat-pembeli-detail-pesanan', '/dashboard/jastip')->name('dashboard-jastip.popup-alamat-pembeli-detail-pesanan');
    Route::redirect('/popup-pembayaran-detail-pesanan', '/dashboard/jastip')->name('dashboard-jastip.popup-pembayaran-detail-pesanan');
    Route::redirect('/template-setting-detail', '/template')->name('template-setting-detail');
    Route::redirect('/template-setting-tambah', '/template/buat')->name('template-setting-tambah');
    Route::redirect('/template-setting', '/template')->name('template-setting');
});

// Pratinjau layar tambahan.
Route::redirect('/ui/login', '/login');
Route::redirect('/ui/daftar', '/register');
Route::redirect('/ui/akun', '/profil');
// 1: Buka halaman profil
Route::view('/ui/pengaturan', 'akun.pengaturan')->middleware('auth')->name('pengaturan');
Route::view('/ui/disimpan', 'pesen-jastip.disimpan');
Route::get('/ui/notifikasi', fn () => view('pesen-jastip.daftar-notifikasi', [
    'daftarNotifikasi' => auth()->user()->notifikasi()->with('pesanan.postinganJastip')->latest('id')->get(),
]))->middleware('auth')->name('notifikasi');
Route::redirect('/ui/pesanan', '/pesanan');
Route::redirect('/ui/progres', '/pesanan');
Route::view('/ui/chat', 'chat.daftar');
Route::view('/ui/chat/percakapan', 'chat.percakapan');
