<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\operator\OperatorBeritaController;
use App\Http\Controllers\operator\OperatorEkstrakurikulerController;
use App\Http\Controllers\operator\OperatorGaleriController;
use App\Http\Controllers\operator\OperatorGuruController;
use App\Http\Controllers\operator\OperatorSiswaController;
use App\Http\Controllers\operator\OperatorProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'profil'])->name('profil');
Route::get('/galeri', [GaleriController::class, 'indexPublik'])->name('galeri.publik');
Route::get('/daftar-ekstrakurikuler', [EkstrakurikulerController::class, 'indexPublik'])->name('ekstrakurikuler');
Route::get('/total-murid', [HomeController::class, 'totalMurid'])->name('total-murid');
Route::get('/total-guru', [HomeController::class, 'totalGuru'])->name('total-guru');
Route::get('/jumlah-murid', function () { return view('jumlah_murid'); })->name('jumlah.murid');

Route::get('/jumlah-guru', function () { return view('jumlah_guru'); })->name('jumlah.guru');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/{id}', [BeritaController::class, 'show'])->name('detailBerita');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['cekLevel:Admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/home', [DashboardController::class, 'index'])->name('admin.home');

    // Profil Sekolah
    Route::prefix('profil-sekolah')->group(function () {
        Route::get('/', [ProfilController::class, 'index'])->name('admin.profil');
        Route::get('/create', [ProfilController::class, 'create'])->name('admin.profil-create');
        Route::post('/', [ProfilController::class, 'store'])->name('admin.profil.store');
        Route::get('/{id}/edit', [ProfilController::class, 'edit'])->name('admin.profil-edit');
        Route::put('/{id}', [ProfilController::class, 'update'])->name('admin.profil.update');
        Route::delete('/{id}', [ProfilController::class, 'destroy'])->name('admin.profil-sekolah.destroy');
    });

    // Berita
    Route::prefix('berita')->group(function () {
        Route::get('/', [BeritaController::class, 'admin'])->name('admin.berita');
        Route::get('/create', [BeritaController::class, 'create'])->name('admin.berita.create');
        Route::post('/', [BeritaController::class, 'store'])->name('admin.berita.store');
        Route::get('/{id}/edit', [BeritaController::class, 'edit'])->name('admin.berita.edit');
        Route::put('/{id}', [BeritaController::class, 'update'])->name('admin.berita.update');
        Route::delete('/{id}', [BeritaController::class, 'destroy'])->name('admin.berita.destroy');
    });

    // Guru
    Route::prefix('guru')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('admin.guru');
        Route::get('/create', [GuruController::class, 'create'])->name('admin.guru.create');
        Route::post('/', [GuruController::class, 'store'])->name('admin.guru.store');
        Route::get('/{id}/edit', [GuruController::class, 'edit'])->name('admin.guru.edit');
        Route::put('/{id}', [GuruController::class, 'update'])->name('admin.guru.update');
        Route::delete('/{id}', [GuruController::class, 'destroy'])->name('admin.guru.destroy');
    });

    // Siswa
    Route::prefix('murid')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('admin.murid');
        Route::get('/create', [SiswaController::class, 'create'])->name('admin.murid.create');
        Route::post('/', [SiswaController::class, 'store'])->name('admin.murid.store');
        Route::get('/{id}/edit', [SiswaController::class, 'edit'])->name('admin.murid.edit');
        Route::put('/{id}', [SiswaController::class, 'update'])->name('admin.murid.update');
        Route::delete('/{id}', [SiswaController::class, 'destroy'])->name('admin.murid.destroy');
    });

    // Ekstrakurikuler
    Route::prefix('eskul')->group(function () {
        Route::get('/', [EkstrakurikulerController::class, 'index'])->name('admin.eskul');
        Route::get('/create', [EkstrakurikulerController::class, 'create'])->name('admin.eskul.create');
        Route::post('/', [EkstrakurikulerController::class, 'store'])->name('admin.eskul.store');
        Route::get('/{ekskul}/edit', [EkstrakurikulerController::class, 'edit'])->name('admin.eskul.edit');
        Route::put('/{ekskul}', [EkstrakurikulerController::class, 'update'])->name('admin.eskul.update');
        Route::delete('/{ekskul}', [EkstrakurikulerController::class, 'destroy'])->name('admin.eskul.destroy');
    });

    // Galeri
    Route::prefix('galeri')->group(function () {
        Route::get('/', [GaleriController::class, 'index'])->name('admin.galeri');
        Route::get('/create', [GaleriController::class, 'create'])->name('admin.galeri.create');
        Route::post('/', [GaleriController::class, 'store'])->name('admin.galeri.store');
        Route::get('/{id}/edit', [GaleriController::class, 'edit'])->name('admin.galeri.edit');
        Route::put('/{id}', [GaleriController::class, 'update'])->name('admin.galeri.update');
        Route::delete('/{id}', [GaleriController::class, 'destroy'])->name('admin.galeri.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Operator Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['cekLevel:Operator'])->prefix('operator')->group(function () {

    // Dashboard
    Route::get('/home', [DashboardController::class, 'indexoperator'])->name('operator.home');

    // Berita
    Route::prefix('berita')->group(function () {
        Route::get('/', [OperatorBeritaController::class, 'index'])->name('operator.berita');
        Route::get('/create', [OperatorBeritaController::class, 'create'])->name('operator.berita.create');
        Route::post('/', [OperatorBeritaController::class, 'store'])->name('operator.berita.store');
        Route::get('/{id}/edit', [OperatorBeritaController::class, 'edit'])->name('operator.berita.edit');
        Route::put('/{id}', [OperatorBeritaController::class, 'update'])->name('operator.berita.update');
        Route::delete('/{id}', [OperatorBeritaController::class, 'destroy'])->name('operator.berita.destroy');
    });

    // Galeri
    Route::prefix('galeri')->group(function () {
        Route::get('/', [OperatorGaleriController::class, 'index'])->name('operator.galeri');
        Route::get('/create', [OperatorGaleriController::class, 'create'])->name('operator.galeri.create');
        Route::post('/', [OperatorGaleriController::class, 'store'])->name('operator.galeri.store');
        Route::get('/{id}/edit', [OperatorGaleriController::class, 'edit'])->name('operator.galeri.edit');
        Route::put('/{id}', [OperatorGaleriController::class, 'update'])->name('operator.galeri.update');
        Route::delete('/{id}', [OperatorGaleriController::class, 'destroy'])->name('operator.galeri.destroy');
    });

    // Ekstrakurikuler
    Route::prefix('ekskul')->group(function () {
        Route::get('/', [OperatorEkstrakurikulerController::class, 'index'])->name('operator.ekskul');
        Route::get('/create', [OperatorEkstrakurikulerController::class, 'create'])->name('operator.ekskul.create');
        Route::post('/', [OperatorEkstrakurikulerController::class, 'store'])->name('operator.ekskul.store');
        Route::get('/{ekskul}/edit', [OperatorEkstrakurikulerController::class, 'edit'])->name('operator.ekskul.edit');
        Route::put('/{ekskul}', [OperatorEkstrakurikulerController::class, 'update'])->name('operator.ekskul.update');
        Route::delete('/{ekskul}', [OperatorEkstrakurikulerController::class, 'destroy'])->name('operator.ekskul.destroy');
    });

    // Profil Sekolah
    Route::get('/profil-sekolah', [OperatorProfilController::class, 'index'])->name('operator.profil-sekolah');

    // Guru & Murid
    Route::get('/guru', [OperatorGuruController::class, 'index'])->name('operator.guru');
    Route::get('/murid', [OperatorSiswaController::class, 'index'])->name('operator.murid');
});
