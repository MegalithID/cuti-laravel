<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\DokumenPegawaiController;
use App\Http\Controllers\MasterGajiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/pengajuan-cuti', [CutiController::class, 'create'])->name('cuti.create');
    Route::post('/pengajuan-cuti', [CutiController::class, 'store'])->name('cuti.store');
    
    Route::get('/riwayat-cuti', [CutiController::class, 'riwayat'])->name('cuti.riwayat');
    Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
    Route::post('/cuti/{id}/status', [CutiController::class, 'updateStatus'])->name('cuti.updateStatus');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');

    Route::get('/dokumen', [DokumenPegawaiController::class, 'index'])->name('dokumen.index');
    Route::post('/dokumen', [DokumenPegawaiController::class, 'store'])->name('dokumen.store');
    Route::get('/dokumen/{id}', [DokumenPegawaiController::class, 'show'])->name('dokumen.show');
    Route::delete('/dokumen/{id}', [DokumenPegawaiController::class, 'destroy'])->name('dokumen.destroy');
    Route::get('/bawahan-saya', [PenilaianController::class, 'indexBawahan'])->name('penilaian.bawahan');
    Route::get('/penilaian/create/{user_id}', [PenilaianController::class, 'create'])->name('penilaian.create');
    Route::post('/penilaian/store/{user_id}', [PenilaianController::class, 'store'])->name('penilaian.store');
    Route::get('/laporan-penilaian', [PenilaianController::class, 'laporanSdm'])->name('penilaian.laporan_sdm');
    Route::get('/penilaian/{id}', [PenilaianController::class, 'show'])->name('penilaian.show');

    Route::middleware(['role:sdm,super_admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/users', [UserController::class, 'store'])->name('user.store');

        Route::post('/users/reset-all-cuti', [UserController::class, 'resetAllCuti'])->name('user.resetAllCuti');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');
        Route::delete('/cuti/{id}', [CutiController::class, 'destroy'])->name('cuti.destroy');

        Route::get('/users/{id}/dokumen', [UserController::class, 'lihatDokumen'])->name('user.dokumen');
        Route::put('/users/{id}/reset-cuti', [UserController::class, 'resetCuti'])->name('user.resetCuti');

        Route::get('/users/{id}/master-gaji', [MasterGajiController::class, 'edit'])->name('master_gaji.edit');
        Route::put('/users/{id}/master-gaji', [MasterGajiController::class, 'update'])->name('master_gaji.update');
        
        Route::post('/users/{id}/dokumen', [UserController::class, 'storeDokumen'])->name('user.dokumen.store');
        
    });
});