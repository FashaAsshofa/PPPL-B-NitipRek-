<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'timeline.index' : 'register');
});
require __DIR__.'/nitiprek-ui.php';
require __DIR__.'/uc-fasha.php';
require __DIR__.'/uc-aiman.php';
require __DIR__.'/uc-anggi.php';
require __DIR__.'/uc-widda.php';
