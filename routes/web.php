<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;

// ----------------------------
// AUTH
// ----------------------------
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);

// ----------------------------
// LOGOUT
// ----------------------------
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// ----------------------------
// DASHBOARD
// ----------------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.dashboard');
    })->name('dashboard');
});

// ----------------------------
// PROFILE (Semua Role)
// ----------------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});

// ----------------------------
// USER MANAGEMENT (Hanya Admin)
// ----------------------------
Route::middleware(['auth', 'checkRole:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
});

// ----------------------------
// FITUR KHUSUS ADMIN & PETUGAS
// ----------------------------
Route::middleware(['auth', 'checkRole:admin,petugas'])->group(function () {

    // Kategori Buku
    Route::resource('categories', CategoryController::class);

    // Buku
    Route::resource('books', BookController::class);

    // Siswa / Anggota
    Route::resource('students', StudentController::class);

    // Pinjaman & Pengembalian
    Route::resource('pinjaman', PinjamanController::class);
    Route::get('pinjaman/kembali/{id}', [PinjamanController::class, 'formPengembalian'])->name('pinjaman.kembali');
    Route::post('pinjaman/kembali/{id}', [PinjamanController::class, 'prosesPengembalian'])->name('pinjaman.kembali.store');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'exportPdf'])->name('laporan.export');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.exportPdf');
});
