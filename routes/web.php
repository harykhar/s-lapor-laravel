<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// HALAMAN UTAMA
Route::get('/', [ReportController::class, 'index'])->name('home');

// TAMU (LOGIN & REGISTER)
Route::middleware('guest')->group(function() {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// USER LOGIN (LOGOUT & LAPOR)
Route::middleware('auth')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Fitur User
    Route::get('/lapor/create', [ReportController::class, 'create'])->name('lapor.create');
    Route::post('/lapor', [ReportController::class, 'store'])->name('lapor.store');
    Route::delete('/lapor/{report}', [ReportController::class, 'destroy'])->name('lapor.destroy');

    // Fitur Teknisi
    Route::get('/teknisi', [ReportController::class, 'technicianIndex'])->name('teknisi.index');
    Route::put('/teknisi/complete/{report}', [ReportController::class, 'completeJob'])->name('teknisi.complete');
});

// ADMIN (DASHBOARD, USERS, CETAK)
Route::middleware(['auth', 'is.admin'])->group(function() {
    Route::get('/admin', [ReportController::class, 'adminIndex'])->name('admin.index');
    Route::get('/admin/report/{report}', [ReportController::class, 'show'])->name('admin.show');
    Route::put('/admin/report/{report}', [ReportController::class, 'updateStatus'])->name('admin.update');
    
    // Manajemen User
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // Cetak PDF (Excel dihapus)
    Route::get('/admin/cetak', [ReportController::class, 'print'])->name('admin.print');
});