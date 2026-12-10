<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\Auth\PemilikAuthController;

/*
|--------------------------------------------------------------------------
| KOSERA — Web Routes
|--------------------------------------------------------------------------
*/

// ══════════════════════════════════════════════════════════════════════
// PUBLIK — Pencari Kost
// ══════════════════════════════════════════════════════════════════════

Route::get('/',        [KosController::class, 'beranda'])->name('beranda');
Route::get('/cari',    [KosController::class, 'cari'])->name('kos.cari');
Route::get('/kos/{id}',[KosController::class, 'detail'])->name('kos.detail');

// Favorit & Bandingkan (session-based)
Route::get('/favorit',              [KosController::class, 'favorit'])->name('kos.favorit');
Route::post('/favorit/{id}/toggle', [KosController::class, 'toggleFavorit'])->name('kos.favorit.toggle');

Route::get('/bandingkan',              [KosController::class, 'bandingkan'])->name('kos.bandingkan');
Route::post('/bandingkan/{id}/toggle', [KosController::class, 'toggleBandingkan'])->name('kos.bandingkan.toggle');
Route::post('/bandingkan/hapus',       [KosController::class, 'hapusBandingkan'])->name('kos.bandingkan.hapus');

// Tentang & Kontak
Route::get('/tentang', [KosController::class, 'tentang'])->name('tentang');
Route::get('/kontak',  [KosController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [KosController::class, 'kirimPesan'])->name('kontak.kirim');

// ══════════════════════════════════════════════════════════════════════
// AUTH — Login & Register Pemilik Kos
// ══════════════════════════════════════════════════════════════════════

Route::middleware('guest:pemilik')->group(function () {
    Route::get('/login',    [PemilikAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [PemilikAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [PemilikAuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[PemilikAuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [PemilikAuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth:pemilik');

// ══════════════════════════════════════════════════════════════════════
// PEMILIK KOS — Dilindungi middleware auth:pemilik
// ══════════════════════════════════════════════════════════════════════

Route::prefix('pemilik')->name('pemilik.')->middleware('auth:pemilik')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kamar/{id}', [DashboardController::class, 'show'])->name('kamar.detail');

    // Kelola Penghuni
    Route::get('/penghuni/tambah',  [PenghuniController::class, 'create'])->name('penghuni.create');
    Route::post('/penghuni/tambah', [PenghuniController::class, 'store'])->name('penghuni.store');

    Route::get('/penghuni/{id}/edit',  [PenghuniController::class, 'edit'])->name('penghuni.edit');
    Route::put('/penghuni/{id}/edit',  [PenghuniController::class, 'update'])->name('penghuni.update');

    Route::get('/penghuni/{id}/hapus',    [PenghuniController::class, 'confirmDelete'])->name('penghuni.confirm-delete');
    Route::delete('/penghuni/{id}/hapus', [PenghuniController::class, 'destroy'])->name('penghuni.destroy');

    Route::patch('/penghuni/{id}/lunas', [PenghuniController::class, 'tandaiLunas'])->name('penghuni.lunas');
});

// Redirect alias lama
Route::redirect('/dashboard',       '/pemilik/dashboard')->name('dashboard');
Route::redirect('/kelola-penghuni', '/pemilik/penghuni/tambah')->name('kelola-penghuni');
