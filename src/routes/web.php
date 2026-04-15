<?php

declare(strict_types=1);

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LaborController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ModalController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\Admin\UserController; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - FIZACORE SYSTEM (VERSION 2026)
|--------------------------------------------------------------------------
*/

// --- GUEST (Hanya bisa diakses jika belum login) ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- AUTH (Semua Menu di bawah wajib Login) ---
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. DASHBOARD
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('access:dashboard');

    // 2. FINANCE (LAPORAN KEUANGAN)
    Route::get('/finance', [FinanceController::class, 'index'])
        ->name('finance.index')
        ->middleware('access:finance'); 

    // 3. KHUSUS OWNER / SUPER ADMIN (MANAJEMEN AKUN)
    Route::middleware(['role:super_admin'])->group(function () {
        Route::prefix('akun')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('admin.users.index');
            Route::post('/store', [UserController::class, 'store'])->name('admin.users.store');
            Route::put('/{id}', [UserController::class, 'update'])->name('admin.users.update'); // ADDED: UPDATE USER
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('admin.users.delete');
        });
    });

    // 4. MASTER DATA (BRAND & LABOR)
    Route::prefix('brands')->middleware('access:brands')->group(function () {
        Route::get('/', [BrandController::class, 'index'])->name('brands.index');
        Route::post('/store', [BrandController::class, 'store'])->name('brands.store');
        Route::put('/{id}', [BrandController::class, 'update'])->name('brands.update'); // ADDED: UPDATE BRAND
        Route::delete('/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
    });

    Route::prefix('labors')->middleware('access:labors')->group(function () {
        Route::get('/', [LaborController::class, 'index'])->name('labors.index');
        Route::post('/store', [LaborController::class, 'store'])->name('labors.store');
        Route::put('/{id}', [LaborController::class, 'update'])->name('labors.update'); // FIX: INI YANG BIKIN SAVE LABORS GAGAL
        Route::delete('/{id}', [LaborController::class, 'destroy'])->name('labors.destroy');
    });

    // 5. PAYROLL (PENGGAJIAN)
    Route::get('/payroll', [PayrollController::class, 'index'])
        ->name('payroll')
        ->middleware('access:payroll');

    Route::prefix('api')->group(function () {
        Route::get('/payroll-data', [PayrollController::class, 'getData'])->name('api.payroll.data');
        Route::post('/save-payroll-debt', [PayrollController::class, 'saveDebt'])->name('api.payroll.save');
    });

    // 6. MODAL OPERASIONAL (INVENTARIS MODAL)
    Route::prefix('operational-modal')->middleware('access:modal')->group(function () {
        Route::get('/', [ModalController::class, 'index'])->name('modal');
        Route::post('/store', [ModalController::class, 'store'])->name('modal.store');
        Route::put('/{id}', [ModalController::class, 'update'])->name('modal.update'); // ADDED: UPDATE MODAL
        Route::delete('/{capital}', [ModalController::class, 'destroy'])->name('modal.delete');
    });

    // 7. JOBS (TRANSAKSI)
    Route::prefix('jobs')->group(function () {
        Route::post('/save', [JobController::class, 'storeOrUpdate'])->name('jobs.storeOrUpdate');
        Route::delete('/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');
    });

    // 8. DATABASE TEKNISI
    Route::prefix('technicians')->middleware('access:technicians')->group(function () {
        Route::get('/', [TechnicianController::class, 'index'])->name('technicians.index');
        Route::post('/', [TechnicianController::class, 'store'])->name('technicians.store');
        Route::put('/{id}', [TechnicianController::class, 'update'])->name('technicians.update'); // ADDED: UPDATE TEKNISI
        Route::delete('/{technician}', [TechnicianController::class, 'destroy'])->name('technicians.delete');
    });

    // 9. HUTANG (CATATAN HUTANG / KASBON)
    Route::prefix('hutang')->middleware('access:hutang')->group(function () {
        Route::get('/', [DebtController::class, 'index'])->name('hutang');
        Route::post('/store', [DebtController::class, 'store'])->name('hutang.store');
        Route::put('/{id}', [DebtController::class, 'update'])->name('hutang.update'); // ADDED: UPDATE HUTANG
        Route::delete('/{debt}', [DebtController::class, 'destroy'])->name('hutang.delete');
    });

    // 10. ABSENSI VISUAL
    Route::get('/absensi', [AttendanceController::class, 'index'])
        ->name('absensi.index')
        ->middleware('access:absensi');
    Route::post('/absensi', [AttendanceController::class, 'store'])->name('absensi.store');

    // 11. HELPERS / API INTERNAL
    Route::prefix('helper')->group(function () {
        Route::get('/check-price', [LaborController::class, 'checkPrice'])->name('api.checkPrice');
        Route::get('/get-types', [LaborController::class, 'getTyps'])->name('api.getTyps');
    });
});