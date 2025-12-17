<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController; // <-- Pastikan ini ada

// --- 1. HALAMAN UTAMA ---
Route::get('/', [ReportController::class, 'index'])->name('home');

// --- 2. GRUP TAMU (Belum Login) ---
Route::middleware('guest')->group(function() {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register (Daftar Akun)
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- 3. GRUP USER LOGIN (Mahasiswa & Admin) ---
Route::middleware('auth')->group(function() {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Fitur Lapor (Mahasiswa)
    Route::get('/lapor/create', [ReportController::class, 'create'])->name('lapor.create');
    Route::post('/lapor', [ReportController::class, 'store'])->name('lapor.store');
    Route::delete('/lapor/{report}', [ReportController::class, 'destroy'])->name('lapor.destroy');
});

// --- 4. GRUP KHUSUS ADMIN ---
Route::middleware(['auth', 'is.admin'])->group(function() {
    // Dashboard & Laporan
    Route::get('/admin', [ReportController::class, 'adminIndex'])->name('admin.index');
    Route::get('/admin/report/{report}', [ReportController::class, 'show'])->name('admin.show');
    Route::put('/admin/report/{report}', [ReportController::class, 'updateStatus'])->name('admin.update');

    // Manajemen User (Fitur Baru)
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});