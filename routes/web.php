<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HasilNilaiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfilController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'showDashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/panduan', fn () => Inertia::render('MainContent/Panduan'))->name('panduan');
    Route::get('/profil', [UserProfilController::class, 'show'])->name('userProfil.show');
    Route::post('/profil', [UserProfilController::class, 'updatePassword'])->name('userProfil.update-password');

    Route::middleware('role:Admin')->group(function () {
        Route::resource('usercontrol', UserController::class)->except('show')->names([
            'index' => 'userControl.index',
            'create' => 'userControl.create',
            'store' => 'userControl.store',
            'edit' => 'userControl.edit',
            'update' => 'userControl.update',
            'destroy' => 'userControl.destroy',
        ]);
        Route::get('/hasilnilai', [HasilNilaiController::class, 'index'])->name('hasilnilai.index');
        Route::get('/penilaian/{nim}', [PenilaianController::class, 'show'])->name('penilaian.show');
    });

    Route::middleware('role:Kahim,Wakahim,Kabid,Kadiv,Staff')->group(function () {
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian/create/{nim}', [PenilaianController::class, 'create'])->name('penilaian.create');
        Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
    });
});
