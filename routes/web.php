<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

// Route login
Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.proses');

// Route logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Route buku hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::resource('buku', BukuController::class)->except('show');
});
