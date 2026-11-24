<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/ui/daftar');
});
require __DIR__.'/nitiprek-ui.php';
