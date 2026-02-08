<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaprodiController;
use App\Http\Controllers\LKMController;
use App\Http\Controllers\PMBController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:PMB')->prefix('pmb')->name('pmb.')->group(function (): void {
        Route::get('/calon', [PMBController::class, 'index'])->name('calon.index');
        Route::get('/calon/create', [PMBController::class, 'create'])->name('calon.create');
        Route::post('/calon', [PMBController::class, 'store'])->name('calon.store');
        Route::post('/calon/{calon}/submit', [PMBController::class, 'submit'])->name('calon.submit');
    });

    Route::middleware('role:LKM')->prefix('lkm')->name('lkm.')->group(function (): void {
        Route::get('/verifikasi', [LKMController::class, 'verifikasi'])->name('verifikasi');
        Route::post('/verifikasi/{calon}', [LKMController::class, 'updateStatus'])->name('verifikasi.update');
        Route::get('/kriteria', [LKMController::class, 'kriteria'])->name('kriteria');
        Route::post('/kriteria/{kriteria}/sub', [LKMController::class, 'storeSubKriteria'])->name('kriteria.sub.store');
        Route::post('/moora/run', [LKMController::class, 'runMoora'])->name('moora.run');
    });

    Route::middleware('role:KAPRODI')->prefix('kaprodi')->name('kaprodi.')->group(function (): void {
        Route::get('/ranking', [KaprodiController::class, 'ranking'])->name('ranking');
        Route::post('/keputusan/{hasil}', [KaprodiController::class, 'tetapkan'])->name('keputusan.tetapkan');
    });
});
