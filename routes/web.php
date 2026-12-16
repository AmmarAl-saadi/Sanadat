<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TaskController;

// ── Auth ──────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Voucher ───────────────────────────────────────────────
Route::get('/', [VoucherController::class, 'index'])->name('voucher.index');
Route::post('/generate-pdf', [VoucherController::class, 'generate'])->name('voucher.generate');
Route::get('/history', [VoucherController::class, 'history'])->name('voucher.history');
Route::get('/voucher/{voucher}', [VoucherController::class, 'show'])->name('voucher.show');
Route::get('/voucher/{voucher}/edit', [VoucherController::class, 'edit'])->name('voucher.edit');
Route::post('/voucher/{voucher}/update', [VoucherController::class, 'update'])->name('voucher.update');
Route::get('/voucher/{voucher}/reprint', [VoucherController::class, 'reprint'])->name('voucher.reprint');
Route::delete('/voucher/{voucher}', [VoucherController::class, 'destroy'])->name('voucher.destroy');



// ── Tasks (Admin assigns, Employee checks done) ──────────
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::post('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');


// ── Admin ─────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/vouchers', [AdminController::class, 'allVouchers'])->name('vouchers');
    Route::get('/status', [AdminController::class, 'voucherStatus'])->name('status');
    Route::post('/voucher/{voucher}/status', [AdminController::class, 'updateVoucherStatus'])->name('voucher.status');
    Route::get('/user/create', [AdminController::class, 'createUser'])->name('user.create');
    Route::post('/user/store', [AdminController::class, 'storeUser'])->name('user.store');
    Route::get('/user/{user}/vouchers', [AdminController::class, 'userVouchers'])->name('user.vouchers');
    Route::post('/user/{user}/approve', [AdminController::class, 'approveUser'])->name('user.approve');
    Route::delete('/user/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');
    Route::delete('/voucher/{voucher}', [AdminController::class, 'deleteVoucher'])->name('voucher.delete');
});

// ── cPanel Helper ──────────────────────────────────────────
Route::get('/storage-link', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        return 'Storage link created successfully!';
    } catch (\Throwable $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/cache-clear', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        return 'All caches cleared successfully!';
    } catch (\Throwable $e) {
        return 'Error: ' . $e->getMessage();
    }
});




