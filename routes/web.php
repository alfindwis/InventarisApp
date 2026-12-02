<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route Autentikasi & Registrasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Route Terautentikasi (Semua Role)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin & Petugas: Persetujuan Peminjaman
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('admin/requests', [BorrowController::class, 'indexAdmin'])->name('admin.requests');
    Route::post('admin/requests/{id}/approve', [BorrowController::class, 'approve'])->name('admin.approve');
    Route::post('admin/requests/{id}/reject', [BorrowController::class, 'reject'])->name('admin.reject');
});

// Admin: Kelola User, Kategori, Barang & Laporan
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('items', ItemController::class);

    Route::get('reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('reports/borrow-history', [ReportController::class, 'borrowHistory'])->name('reports.history');
});

// Petugas: Serah-Terima Barang & Proses Pengembalian
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('petugas/handovers', [BorrowController::class, 'handoverForm'])->name('petugas.handoverForm');
    Route::post('petugas/handovers/{id}', [BorrowController::class, 'handover'])->name('petugas.handover');

    Route::get('petugas/returns', [ReturnController::class, 'returnForm'])->name('petugas.returnForm');
    Route::post('petugas/returns/{id}', [ReturnController::class, 'processReturn'])->name('petugas.processReturn');
});

// Peminjam: Ajukan Peminjaman & Riwayat Pribadi
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('borrow', [BorrowController::class, 'create'])->name('borrow.create');
    Route::post('borrow', [BorrowController::class, 'store'])->name('borrow.store');
    Route::get('my-requests', [BorrowController::class, 'indexUser'])->name('borrow.myrequests');
});