<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\User\PeminjamanController as UserPeminjamanController;
use App\Http\Controllers\User\PengembalianController as UserPengembalianController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman User
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-buku', [HomeController::class, 'katalogBuku'])->name('user.katalog-buku');

// Fitur anggota (wajib login sebagai user)
Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('/peminjaman-saya', [UserPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/pinjam/{buku}', [UserPeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/pinjam/{buku}', [UserPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/kembalikan/{peminjaman}', [UserPengembalianController::class, 'create'])->name('pengembalian.create');
    Route::post('/kembalikan/{peminjaman}', [UserPengembalianController::class, 'store'])->name('pengembalian.store');
});

// Dashboard berdasarkan Role
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// Halaman Admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kelola Data
    Route::resource('buku', BukuController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Autentikasi Breeze
require __DIR__ . '/auth.php';
