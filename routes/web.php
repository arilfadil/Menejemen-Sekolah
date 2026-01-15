<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\JamPelajaranController;
use App\Http\Controllers\Admin\JadwalKelasController;
use App\Http\Controllers\Admin\PrestasiController;    
use App\Http\Controllers\Admin\PelanggaranController; 
use App\Http\Controllers\Admin\PoinSiswaController;
use App\Http\Controllers\Admin\RekapPoinController;
use App\Http\Controllers\Admin\AbsenController;
use App\Http\Controllers\Admin\LaporanPoinController;
use App\Http\Controllers\Admin\ExportController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
| Saat aplikasi dibuka → LANGSUNG KE LOGIN
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ======================
    // CRUD MASTER DATA
    // ======================

    // Kelas
    Route::resource('kelas', KelasController::class);

    // Siswa
    Route::resource('siswa', SiswaController::class);

    // Mata Pelajaran
    Route::resource('mapel', MapelController::class);

    //Jam Pelajaran
    Route::resource('jam', JamPelajaranController::class);

    //jadwal kelas
    Route::resource('jadwal', JadwalKelasController::class);

    

Route::resource('absen', AbsenController::class)
    ->only(['index', 'create', 'store', 'destroy']);


Route::resource('prestasi', PrestasiController::class);
Route::resource('pelanggaran', PelanggaranController::class);


Route::get('poin', [PoinSiswaController::class, 'index'])->name('poin.index');
Route::get('poin/create', [PoinSiswaController::class, 'create'])->name('poin.create');
Route::post('poin', [PoinSiswaController::class, 'store'])->name('poin.store');



Route::get('/rekap-poin', [RekapPoinController::class, 'index'])
    ->name('rekap-poin.index');



Route::get('/laporan/poin', [LaporanPoinController::class, 'poin'])
    ->name('laporan.poin');



Route::get('/export', [ExportController::class, 'index'])
    ->name('export.index');

Route::get('/export/siswa', [ExportController::class, 'siswa'])
    ->name('export.siswa');

Route::get('/export/kelas', [ExportController::class, 'kelas'])
    ->name('export.kelas');

Route::get('/export/poin', [ExportController::class, 'poin'])
    ->name('export.poin');



    // ======================
    // PROFILE (BREEZE)
    // ======================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (LOGIN, LOGOUT, dll)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
