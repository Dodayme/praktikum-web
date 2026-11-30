<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

// Login dan logout
Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.proses');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Semua pengguna yang sudah login boleh melihat daftar buku
Route::middleware('auth')->group(function () {

    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    // Hanya admin yang boleh melakukan CRUD
    Route::middleware('can:kelola-buku')->group(function () {
        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);
    });

});
