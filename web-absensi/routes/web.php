<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/absensi', function () {
    return view('absensi');
});

Route::get('/rekap', function () {
    return view('rekap');
});