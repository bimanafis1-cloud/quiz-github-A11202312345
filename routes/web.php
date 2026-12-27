<?php

use App\Http\Controllers\Admin\AdminExportController;
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatPendaftaranController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::name('admin.')->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        Route::get('/dokter/export/excel', [AdminExportController::class, 'dokterExcel'])->name('dokter.export.excel');
        Route::get('/dokter/export/pdf', [AdminExportController::class, 'dokterPdf'])->name('dokter.export.pdf');
        Route::get('/pasien/export/excel', [AdminExportController::class, 'pasienExcel'])->name('pasien.export.excel');
        Route::get('/pasien/export/pdf', [AdminExportController::class, 'pasienPdf'])->name('pasien.export.pdf');
        Route::resource('polis', AdminPoliController::class)->except(['show'])->names('polis');
        Route::resource('dokter', DokterController::class)->except(['show'])->names('dokter');
        Route::resource('pasien', PasienController::class)->except(['show'])->names('pasien');
    });

    Route::get('/obat/export/excel', [AdminExportController::class, 'obatExcel'])->name('admin.obat.export.excel');
    Route::get('/obat/export/pdf', [AdminExportController::class, 'obatPdf'])->name('admin.obat.export.pdf');
    Route::resource('obat', ObatController::class)->except(['show']);
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::view('/dashboard', 'dokter.dashboard')->name('dokter.dashboard');
    Route::resource('jadwal-periksa', JadwalPeriksaController::class)
        ->except(['show'])
        ->parameters(['jadwal-periksa' => 'jadwalPeriksa'])
        ->names('jadwal-periksa');
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
        ->name('periksa-pasien.index');
    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
        ->whereNumber('id')
        ->name('periksa-pasien.create');
    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
        ->name('periksa-pasien.store');
    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
        ->name('riwayat-pasien.index');
    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
        ->whereNumber('id')
        ->name('riwayat-pasien.show');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::view('/dashboard', 'pasien.dashboard')->name('pasien.dashboard');
    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])->name('pasien.daftar.submit');
    Route::get('/riwayat', [RiwayatPendaftaranController::class, 'index'])->name('pasien.riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatPendaftaranController::class, 'show'])
        ->whereNumber('id')
        ->name('pasien.riwayat.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile/password', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/password', [ProfileController::class, 'update'])->name('profile.update');
});
