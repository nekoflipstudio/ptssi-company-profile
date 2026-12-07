<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (Company Profile)
|--------------------------------------------------------------------------
*/
Route::get('/', [LayananController::class, 'index'])->name('home');
Route::get('/profil', [LayananController::class, 'profil'])->name('profil');
Route::get('/layanan', [LayananController::class, 'layanan'])->name('layanan');
Route::get('/layanan/{id}', [LayananController::class, 'detail'])->whereNumber('id')->name('layanan.detail');
Route::get('/kontak', [LayananController::class, 'kontak'])->name('kontak');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');

/*
|--------------------------------------------------------------------------
| Authentication manual (Session + Hash)
|--------------------------------------------------------------------------
*/
Route::middleware('admin.guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware "admin")
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('artikel', AdminArtikelController::class)
        ->except('show')->parameters(['artikel' => 'artikel']);
    Route::resource('layanan', AdminLayananController::class)
        ->except('show')->parameters(['layanan' => 'layanan']);
    Route::resource('galeri', AdminGaleriController::class)
        ->except('show')->parameters(['galeri' => 'galeri']);
    Route::resource('profil', AdminProfilController::class)
        ->except('show')->parameters(['profil' => 'profil']);

    // Report + export PDF
    Route::get('laporan/layanan', [LaporanController::class, 'layanan'])->name('laporan.layanan');
    Route::get('laporan/layanan/pdf', [LaporanController::class, 'layananPdf'])->name('laporan.layanan.pdf');
    Route::get('laporan/artikel', [LaporanController::class, 'artikel'])->name('laporan.artikel');
    Route::get('laporan/artikel/pdf', [LaporanController::class, 'artikelPdf'])->name('laporan.artikel.pdf');
});
