<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PemeliharaanController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/admin', function () {
    return view('homeAdmin');
})->name('homeAdmin');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware(['auth', 'is_admin', 'prevent-back-history'])->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');

    Route::get('/admin/beranda', [KaryawanController::class, 'dashboard'])->name('admin.beranda');

    Route::get('/admin/kalender', [KaryawanController::class, 'kalender'])->name('admin.kalender');

    Route::get('/admin/aset', [AsetController::class, 'index'])->name('aset.index');
    Route::post('/admin/aset', [AsetController::class, 'store'])->name('aset.store');
    Route::put('/admin/aset/{id_aset}', [AsetController::class, 'update'])->name('aset.update');
    Route::delete('/admin/aset/{id_aset}', [AsetController::class, 'destroy'])->name('aset.destroy');
    Route::get('/admin/aset/{id_aset}/pdf', [AsetController::class, 'laporan'])->name('aset.pdf');

    Route::get('/admin/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::post('/admin/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::put('/admin/karyawan/{id_karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/admin/karyawan/{id_karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

    Route::get('/admin/peminjaman', [PeminjamanController::class, 'peminjaman'])->name('peminjaman');
    Route::put('/admin/peminjaman/{id_peminjaman}/accept', [PeminjamanController::class, 'accept'])->name('accept');
    Route::put('/admin/peminjaman/{id_peminjaman}/decline', [PeminjamanController::class, 'decline'])->name('decline');
    Route::put('/admin/peminjaman/{id_peminjaman}', [PeminjamanController::class, 'update'])->name('update');
    Route::get('/admin/peminjaman/{id_peminjaman}/pengembalianpdf', [PeminjamanController::class, 'pengembalianpdf'])->name('pengembalian.pdf');

    Route::get('/admin/pemeliharaan', [PemeliharaanController::class, 'index'])->name('pemeliharaan.index');
    Route::post('/admin/pemeliharaan', [PemeliharaanController::class, 'store'])->name('pemeliharaan.store');
    Route::put('/admin/pemeliharaan/{id_karyawan}', [PemeliharaanController::class, 'update'])->name('pemeliharaan.update');
    Route::delete('/admin/pemeliharaan/{id_karyawan}', [PemeliharaanController::class, 'destroy'])->name('pemeliharaan.destroy');
    Route::get('/admin/pemeliharaan/laporan', [PemeliharaanController::class, 'laporan'])->name('pemeliharaan.laporan');

});

Route::middleware('auth', 'prevent-back-history')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/daftar', [PeminjamanController::class, 'index'])->name('daftar');
    Route::get('/pinjam', [PeminjamanController::class, 'formKosong'])->name('formKosong');
    Route::get('/pinjam/{id_aset}', [PeminjamanController::class, 'form'])->name('form');
    Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('store');
    Route::get('/histori', [PeminjamanController::class, 'histori'])->name('histori');
    Route::put('/histori/{id_peminjaman}/cancel', [PeminjamanController::class, 'cancel'])->name('cancel');
    Route::put('/histori/{id_peminjaman}/edit', [PeminjamanController::class, 'editTanggal'])->name('editTanggal');
    Route::get('/peminjaman/{id_peminjaman}/peminjamanpdf', [PeminjamanController::class, 'peminjamanpdf'])->name('peminjaman.pdf');
});