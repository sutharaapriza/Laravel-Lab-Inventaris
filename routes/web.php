<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MutationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Kategori (lihat untuk semua role login, tulis khusus Admin)
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::middleware('role:admin')->prefix('kategori')->name('categories.')->group(function () {
        Route::get('/tambah', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/ubah', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::patch('/{category}/status', [CategoryController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Lokasi (lihat untuk semua role login, tulis khusus Admin)
    Route::get('/lokasi', [LocationController::class, 'index'])->name('locations.index');
    Route::middleware('role:admin')->prefix('lokasi')->name('locations.')->group(function () {
        Route::get('/tambah', [LocationController::class, 'create'])->name('create');
        Route::post('/', [LocationController::class, 'store'])->name('store');
        Route::get('/{location}/ubah', [LocationController::class, 'edit'])->name('edit');
        Route::put('/{location}', [LocationController::class, 'update'])->name('update');
        Route::patch('/{location}/status', [LocationController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Data Barang
    Route::prefix('barang')->name('items.')->group(function () {
        Route::get('/', [ItemController::class, 'index'])->name('index');
        Route::get('/tambah', [ItemController::class, 'create'])->name('create');
        Route::post('/', [ItemController::class, 'store'])->name('store');
        Route::get('/{item}', [ItemController::class, 'show'])->name('show');
        Route::get('/{item}/ubah', [ItemController::class, 'edit'])->name('edit');
        Route::put('/{item}', [ItemController::class, 'update'])->name('update');
        Route::patch('/{item}/hapuskan', [ItemController::class, 'dispose'])
            ->middleware('role:admin')
            ->name('dispose');
    });

    // Mutasi Barang
    Route::prefix('mutasi')->name('mutations.')->group(function () {
        Route::get('/', [MutationController::class, 'index'])->name('index');
        Route::get('/tambah', [MutationController::class, 'create'])->name('create');
        Route::post('/', [MutationController::class, 'store'])->name('store');
        Route::get('/{mutation}', [MutationController::class, 'show'])->name('show');
    });

    // Peminjaman & Pengembalian
    Route::prefix('peminjaman')->name('loans.')->group(function () {
        Route::get('/', [LoanController::class, 'index'])->name('index');
        Route::get('/tambah', [LoanController::class, 'create'])->name('create');
        Route::post('/', [LoanController::class, 'store'])->name('store');
        Route::get('/{loan}', [LoanController::class, 'show'])->name('show');
    });

    Route::get('/pengembalian', [ReturnController::class, 'index'])->name('returns.index');
    Route::post('/peminjaman/{loan}/pengembalian', [ReturnController::class, 'store'])->name('returns.store');

    // Laporan Inventaris (dapat diakses Admin & Laboran)
    Route::prefix('laporan')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/per-lokasi', [ReportController::class, 'byLocation'])->name('by-location');
        Route::get('/per-kategori', [ReportController::class, 'byCategory'])->name('by-category');
        Route::get('/kondisi', [ReportController::class, 'condition'])->name('condition');
        Route::get('/mutasi', [ReportController::class, 'mutations'])->name('mutations');
        Route::get('/peminjaman', [ReportController::class, 'loans'])->name('loans');
        Route::get('/keterlambatan', [ReportController::class, 'overdue'])->name('overdue');
        Route::get('/ekspor/{type}', [ReportController::class, 'exportCsv'])->name('export');
    });

    // Manajemen Pengguna (khusus Admin)
    Route::middleware('role:admin')->prefix('pengguna')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/tambah', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/ubah', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/status', [UserController::class, 'toggleStatus'])->name('toggle-status');
    });
});
