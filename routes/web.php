<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SiswaController;

// Login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Admin routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/buku', [BukuController::class, 'index'])->name('admin.buku');
    Route::post('/buku', [BukuController::class, 'store']);
    Route::put('/buku/{buku}', [BukuController::class, 'update']);
    Route::delete('/buku/{buku}', [BukuController::class, 'destroy']);

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('admin.transaksi');
    Route::post('/transaksi', [TransaksiController::class, 'store']);
    Route::patch('/transaksi/{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan']);
    Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy']);

    Route::get('/anggota', [AnggotaController::class, 'index'])->name('admin.anggota');
    Route::post('/anggota', [AnggotaController::class, 'store']);
    Route::put('/anggota/{user}', [AnggotaController::class, 'update']);
    Route::delete('/anggota/{user}', [AnggotaController::class, 'destroy']);
});

// User/Siswa
Route::middleware(['auth'])->prefix('siswa')->group(function () {
    Route::get('/peminjaman', [SiswaController::class, 'peminjaman'])->name('siswa.peminjaman');
    Route::post('/pinjam', [SiswaController::class, 'pinjam'])->name('siswa.pinjam');
    Route::get('/pengembalian', [SiswaController::class, 'pengembalian'])->name('siswa.pengembalian');
    Route::patch('/kembalikan/{transaksi}', [SiswaController::class, 'kembalikan'])->name('siswa.kembalikan');
});
