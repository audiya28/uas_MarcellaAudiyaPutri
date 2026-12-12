<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RekamMedisController;
use Illuminate\Support\Facades\Route;

// Halaman depan publik (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/statistik', [HomeController::class, 'statistik'])->name('statistik');
Route::get('/data-rekam-medis', [HomeController::class, 'rekamMedis'])->name('public.rekam-medis');

// Autentikasi custom (login menggunakan username)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman backend (wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/rekam-medis/export-pdf', [RekamMedisController::class, 'exportPdf'])
        ->name('rekam-medis.export-pdf');

    Route::resource('rekam-medis', RekamMedisController::class)
        ->parameters(['rekam-medis' => 'id']);
});
