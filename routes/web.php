<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminDesaController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangBantuanController;
use App\Http\Controllers\PenerimaanBarangController;
use App\Http\Controllers\PenerimaBantuanController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\BpbdPermohonanController;
use App\Http\Controllers\BpbdPenerimaController;
use App\Http\Controllers\BpbdLaporanController;
use App\Http\Controllers\PenyaluranController;
use App\Http\Controllers\KabidKedlogPenerimaController;
use App\Http\Controllers\KabidKedlogPermohonanController;
use App\Http\Controllers\KabidKedlogPenyaluranController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    // General dashboard route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Role-specific dashboard routes
    Route::get('/dashboard/admin-bpbd', [DashboardController::class, 'adminBpbd'])->name('dashboard.admin_bpbd');
    Route::get('/dashboard/admin-desa', [DashboardController::class, 'adminDesa'])->name('dashboard.admin_desa');
    Route::get('/dashboard/supplier', [DashboardController::class, 'supplier'])->name('dashboard.supplier');
    Route::get('/dashboard/kabid-kedlog', [DashboardController::class, 'kabidKedlog'])->name('dashboard.kabid_kedlog');
    Route::get('/dashboard/user', [DashboardController::class, 'user'])->name('dashboard.user');

    // User Admin BPBD CRUD routes
    Route::prefix('bpbd/user')->name('bpbd.user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Admin Desa CRUD routes
    Route::prefix('bpbd/desa')->name('bpbd.desa.')->group(function () {
        Route::get('/', [AdminDesaController::class, 'index'])->name('index');
        Route::get('/create', [AdminDesaController::class, 'create'])->name('create');
        Route::post('/', [AdminDesaController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminDesaController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminDesaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminDesaController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminDesaController::class, 'destroy'])->name('destroy');
    });

    // Supplier CRUD routes
    Route::prefix('bpbd/supplier')->name('bpbd.supplier.')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('index');
        Route::get('/create', [SupplierController::class, 'create'])->name('create');
        Route::post('/', [SupplierController::class, 'store'])->name('store');
        Route::get('/{id}', [SupplierController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SupplierController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SupplierController::class, 'update'])->name('update');
        Route::delete('/{id}', [SupplierController::class, 'destroy'])->name('destroy');
    });

    // Barang Bantuan CRUD routes
    Route::prefix('bpbd/barang')->name('bpbd.barang.')->group(function () {
        Route::get('/', [BarangBantuanController::class, 'index'])->name('index');
        Route::get('/create', [BarangBantuanController::class, 'create'])->name('create');
        Route::post('/', [BarangBantuanController::class, 'store'])->name('store');
        Route::get('/{barang}', [BarangBantuanController::class, 'show'])->name('show');
        Route::get('/{barang}/edit', [BarangBantuanController::class, 'edit'])->name('edit');
        Route::put('/{barang}', [BarangBantuanController::class, 'update'])->name('update');
        Route::delete('/{barang}', [BarangBantuanController::class, 'destroy'])->name('destroy');
    });

    // Penerimaan Barang CRUD routes
    Route::prefix('bpbd/penerimaan-barang')->name('bpbd.penerimaan-barang.')->group(function () {
        Route::get('/', [PenerimaanBarangController::class, 'index'])->name('index');
        Route::get('/create', [PenerimaanBarangController::class, 'create'])->name('create');
        Route::post('/', [PenerimaanBarangController::class, 'store'])->name('store');
        Route::get('/{id}', [PenerimaanBarangController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PenerimaanBarangController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PenerimaanBarangController::class, 'update'])->name('update');
        Route::delete('/{id}', [PenerimaanBarangController::class, 'destroy'])->name('destroy');
    });

    // BPBD Permohonan Bantuan routes (read-only)
    Route::prefix('bpbd/permohonan')->name('bpbd.permohonan.')->group(function () {
        Route::get('/', [BpbdPermohonanController::class, 'index'])->name('index');
    });

    // BPBD Penerima Bantuan routes (read-only)
    Route::prefix('bpbd/penerima')->name('bpbd.penerima.')->group(function () {
        Route::get('/', [BpbdPenerimaController::class, 'index'])->name('index');
    });

    // BPBD Laporan routes
    Route::prefix('bpbd/laporan')->name('bpbd.laporan.')->group(function () {
        Route::get('/', [BpbdLaporanController::class, 'index'])->name('index');
        Route::get('/cetak', [BpbdLaporanController::class, 'cetak'])->name('cetak');
    });

    // Penyaluran CRUD routes
    Route::prefix('penyaluran')->name('penyaluran.')->group(function () {
        Route::get('/', [PenyaluranController::class, 'index'])->name('index');
        Route::get('/create', [PenyaluranController::class, 'create'])->name('create');
        Route::post('/', [PenyaluranController::class, 'store'])->name('store');
        Route::get('/{penyaluran}', [PenyaluranController::class, 'show'])->name('show');
        Route::get('/{penyaluran}/edit', [PenyaluranController::class, 'edit'])->name('edit');
        Route::put('/{penyaluran}', [PenyaluranController::class, 'update'])->name('update');
        Route::delete('/{penyaluran}', [PenyaluranController::class, 'destroy'])->name('destroy');
    });

    // Penerima Bantuan CRUD routes
    Route::prefix('admin_desa/penerima')->name('admin_desa.penerima.')->group(function () {
        Route::get('/', [PenerimaBantuanController::class, 'index'])->name('index');
        Route::get('/create', [PenerimaBantuanController::class, 'create'])->name('create');
        Route::post('/', [PenerimaBantuanController::class, 'store'])->name('store');
        Route::get('/{id}', [PenerimaBantuanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PenerimaBantuanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PenerimaBantuanController::class, 'update'])->name('update');
        Route::delete('/{id}', [PenerimaBantuanController::class, 'destroy'])->name('destroy');
    });

    // Admin Desa Penyaluran routes (read-only with search)
    Route::prefix('admin_desa/penyaluran')->name('admin_desa.penyaluran.')->group(function () {
        Route::get('/', [PenyaluranController::class, 'adminDesaIndex'])->name('index');
        Route::get('/{penyaluran}', [PenyaluranController::class, 'adminDesaShow'])->name('show');
    });

    // Permohonan Bantuan CRUD routes
    Route::prefix('admin_desa/permohonan')->name('admin_desa.permohonan.')->group(function () {
        Route::get('/', [PermohonanController::class, 'index'])->name('index');
        Route::get('/create', [PermohonanController::class, 'create'])->name('create');
        Route::post('/', [PermohonanController::class, 'store'])->name('store');
        Route::get('/{permohonan}', [PermohonanController::class, 'show'])->name('show');
        Route::get('/{permohonan}/edit', [PermohonanController::class, 'edit'])->name('edit');
        Route::put('/{permohonan}', [PermohonanController::class, 'update'])->name('update');
        Route::delete('/{permohonan}', [PermohonanController::class, 'destroy'])->name('destroy');
    });

    // Kabid Kedlog Penerima Bantuan routes (read-only with search)
    Route::prefix('kabid_kedlog/penerima')->name('kabid_kedlog.penerima.')->group(function () {
        Route::get('/', [KabidKedlogPenerimaController::class, 'index'])->name('index');
        Route::get('/{id}', [KabidKedlogPenerimaController::class, 'show'])->name('show');
    });

    // Kabid Kedlog Permohonan Bantuan routes (read-only with search)
    Route::prefix('kabid_kedlog/permohonan')->name('kabid_kedlog.permohonan.')->group(function () {
        Route::get('/', [KabidKedlogPermohonanController::class, 'index'])->name('index');
        Route::get('/{id}', [KabidKedlogPermohonanController::class, 'show'])->name('show');
    });

    // Kabid Kedlog Penyaluran routes (read-only with search)
    Route::prefix('kabid_kedlog/penyaluran')->name('kabid_kedlog.penyaluran.')->group(function () {
        Route::get('/', [KabidKedlogPenyaluranController::class, 'index'])->name('index');
        Route::get('/{penyaluran}', [KabidKedlogPenyaluranController::class, 'show'])->name('show');
    });
});
