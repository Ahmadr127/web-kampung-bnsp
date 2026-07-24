<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\JuaraController as AdminJuaraController;
use App\Http\Controllers\Admin\LombaController as AdminLombaController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LombaController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('/lomba', [LombaController::class, 'index'])->name('lombas.index');
Route::get('/lomba/{lomba:slug}', [LombaController::class, 'show'])->name('lombas.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password/send', [PasswordResetController::class, 'send'])->name('password.send');
    Route::post('/lupa-password/reset', [PasswordResetController::class, 'reset'])->name('password.reset');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/lomba/{lomba:slug}/daftar', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/lomba/{lomba:slug}/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::resource('events', AdminEventController::class)->except(['show']);
    Route::resource('lombas', AdminLombaController::class)->except(['show']);

    Route::get('/pendaftarans', [AdminPendaftaranController::class, 'index'])->name('pendaftarans.index');
    Route::patch('/pendaftarans/{pendaftaran}/status', [AdminPendaftaranController::class, 'updateStatus'])->name('pendaftarans.status');
    Route::delete('/pendaftarans/{pendaftaran}', [AdminPendaftaranController::class, 'destroy'])->name('pendaftarans.destroy');

    Route::resource('juaras', AdminJuaraController::class)->except(['show']);
    Route::get('/juaras/{juara}/sertifikat', [AdminJuaraController::class, 'exportPdf'])->name('juaras.sertifikat');
});
