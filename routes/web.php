<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('siswa', [SiswaController::class, 'index'])->name('students.index');
    Route::get('siswa/export/pdf', [PDFController::class, 'exportSiswa'])->name('students.export.pdf');

    Route::get('obat', [ObatController::class, 'index'])->name('medicines.index');
    Route::get('obat/export/pdf', [PDFController::class, 'exportObat'])->name('medicines.export.pdf');

    Route::get('kunjungan', [KunjunganController::class, 'index'])->name('visits.index');
    Route::get('kunjungan/export/pdf', [KunjunganController::class, 'exportPdf'])->name('visits.export.pdf');
    Route::get('kunjungan/export/excel', [KunjunganController::class, 'exportExcel'])->name('visits.export.excel');

    Route::middleware('role:admin')->group(function () {
        Route::resource('siswa', SiswaController::class)
            ->except(['index', 'show'])
            ->names('students')
            ->parameters(['siswa' => 'student']);

        Route::resource('obat', ObatController::class)
            ->except(['index', 'show'])
            ->names('medicines')
            ->parameters(['obat' => 'medicine']);

        Route::resource('kunjungan', KunjunganController::class)
            ->except(['index', 'show'])
            ->names('visits')
            ->parameters(['kunjungan' => 'visit']);
    });
});