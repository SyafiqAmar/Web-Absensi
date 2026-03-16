<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

Route::get('/register', [RegisterController::class, 'showRegister']);
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/absensi', [AbsensiController::class, 'index'])->middleware('auth');
Route::post('/absensi', [AbsensiController::class, 'store'])->middleware('auth');

Route::get('/rekap', function () {
    return view('rekap');
})->middleware('auth');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth')->middleware(function ($request, $next) {
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }
    return $next($request);
});
