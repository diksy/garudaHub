<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

// Halaman Publik
Route::get('/', [ProjectController::class, 'index'])->name('home');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');

// Auth Guest (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Klien: Pasang Proyek
    Route::get('/project/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/project', [ProjectController::class, 'store'])->name('projects.store');

    // Klien: Pilih Pemenang Lelang
    Route::post('/projects/{project}/bids/{bid}/pick', [BidController::class, 'pickWinner'])->name('bids.pick');

    // Developer: Kirim Penawaran (Bid)
    Route::post('/projects/{project}/bid', [BidController::class, 'store'])->name('bids.store');

    // Admin Panel
    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.user.role');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.user.destroy');
        Route::delete('/projects/{project}', [AdminController::class, 'destroyProject'])->name('admin.project.destroy');
    });
});
