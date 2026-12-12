<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Halaman Pengunjung 
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// Halaman Login & Logout Manual
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Dilindungi Middleware 'admin')
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD Data Layanan & Report PDF
    Route::get('/layanan', [LayananController::class, 'adminIndex'])->name('admin.layanan.index');
    Route::get('/layanan/pdf', [LayananController::class, 'cetakPdf'])->name('admin.layanan.pdf');
    Route::get('/layanan/create', [LayananController::class, 'create'])->name('admin.laysanan.create');
    Route::post('/layanan', [LayananController::class, 'store'])->name('admin.layanan.store');
    Route::get('/layanan/{id}/edit', [LayananController::class, 'edit'])->name('admin.layanan.edit');
    Route::put('/layanan/{id}', [LayananController::class, 'update'])->name('admin.layanan.update');
    Route::delete('/layanan/{id}', [LayananController::class, 'destroy'])->name('admin.layanan.destroy');

    // CRUD Data Artikel
    Route::get('/artikel', [ArtikelController::class, 'index'])->name('admin.artikel.index');
    Route::get('/artikel/create', [ArtikelController::class, 'create'])->name('admin.artikel.create');
    Route::post('/artikel', [ArtikelController::class, 'store'])->name('admin.artikel.store');
    Route::get('/artikel/{id}/edit', [ArtikelController::class, 'edit'])->name('admin.artikel.edit');
    Route::put('/artikel/{id}', [ArtikelController::class, 'update'])->name('admin.artikel.update');
    Route::delete('/artikel/{id}', [ArtikelController::class, 'destroy'])->name('admin.artikel.destroy');

    // CRUD Profil Perusahaan
    Route::get('/profil', [ProfilController::class, 'index'])->name('admin.profil.index');
    Route::get('/profil/create', [ProfilController::class, 'create'])->name('admin.profil.create');
    Route::post('/profil', [ProfilController::class, 'store'])->name('admin.profil.store');
    Route::get('/profil/{id}/edit', [ProfilController::class, 'edit'])->name('admin.profil.edit');
    Route::put('/profil/{id}', [ProfilController::class, 'update'])->name('admin.profil.update');
    Route::delete('/profil/{id}', [ProfilController::class, 'destroy'])->name('admin.profil.destroy');

    // CRUD Data Galeri
    Route::get('/galeri', [GaleriController::class, 'index'])->name('admin.galeri.index');
    Route::get('/galeri/create', [GaleriController::class, 'create'])->name('admin.galeri.create');
    Route::post('/galeri', [GaleriController::class, 'store'])->name('admin.galeri.store');
    Route::get('/galeri/{id}/edit', [GaleriController::class, 'edit'])->name('admin.galeri.edit');
    Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('admin.galeri.update');
    Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('admin.galeri.destroy');
});
Route::get('/setup-db', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    return 'SUKSES: ' . \App\Models\User::count() . ' user terdaftar di database.';
});