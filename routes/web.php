<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('pasien')->name('pasien.')->group(function () {
        Route::get('/', [PasienController::class, 'index'])->name('index');
        Route::post('/', [PasienController::class, 'store'])->name('store');
        Route::get('/{pasien}', [PasienController::class, 'show'])->name('show');
        Route::post('/{pasien}', [PasienController::class, 'update'])->name('update');
        Route::post('/{pasien}/delete', [PasienController::class, 'destroy'])->name('destroy');
        Route::get('/utils/select2', [PasienController::class, 'select2'])->name('utils.select2');
    });

    Route::prefix('kunjungan')->name('kunjungan.')->group(function () {
        Route::get('/', [KunjunganController::class, 'index'])->name('index');
        Route::post('/', [KunjunganController::class, 'store'])->name('store');
        Route::get('/{kunjungan}', [KunjunganController::class, 'show'])->name('show');
        Route::post('/{kunjungan}', [KunjunganController::class, 'update'])->name('update');
        Route::post('/{kunjungan}/delete', [KunjunganController::class, 'destroy'])->name('destroy');
        Route::prefix('utils')->name('utils.')->group(function () {
            Route::prefix('select2')->name('select2.')->group(function () {
                Route::get('/dokter', [KunjunganController::class, 'select2Dokter'])->name('dokter');
                Route::get('/poli', [KunjunganController::class, 'select2Poli'])->name('poli');
                Route::get('/penjamin', [KunjunganController::class, 'select2Penjamin'])->name('penjamin');
            });
        });
    });
});

require __DIR__ . '/auth.php';
