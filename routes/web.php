<?php

use Illuminate\Support\Facades\Cache;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'timeline.index' : 'register');
});
// Dipanggil resources/js/app.js untuk mengetahui apakah ada data yang berubah.
Route::get('/sinkron', fn () => response()->json(['versi' => (int) Cache::get('versi_data', 0)]))->middleware('auth');

require __DIR__.'/nitiprek-ui.php';
require __DIR__.'/uc-fasha.php';
require __DIR__.'/uc-aiman.php';
require __DIR__.'/uc-anggi.php';
require __DIR__.'/uc-widda.php';
