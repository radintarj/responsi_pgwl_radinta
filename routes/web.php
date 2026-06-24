<?php

use App\Http\Controllers\JalurController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/', [PetaController::class, 'index'])->name('peta');
    Route::get('/dashboard', [PetaController::class, 'dashboard'])->name('dashboard');
    Route::resource('lokasi', LokasiController::class);
    Route::resource('jalur', JalurController::class);
    Route::resource('wilayah', WilayahController::class);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
