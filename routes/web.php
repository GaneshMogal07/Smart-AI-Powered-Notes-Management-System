<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/docs', function () {
    return view('swagger');
});

Route::get('/swagger', function () {
    return view('swagger');
});
