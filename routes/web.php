<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Admin\UserResetController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\ResetPasswordController;

// 🔹 Halaman utama redirect ke dashboard keuangan
Route::get('/', function () {
    return redirect('/keuangan');
});

// 🔹 AUTH (Login & Register)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔹 DASHBOARD & TRANSAKSI
Route::get('/dashboard', [TransaksiController::class, 'dashboard'])->name('dashboard');
Route::get('/keuangan', [TransaksiController::class, 'dashboard'])->name('keuangan');

Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

// 🔹 LAPORAN KEUANGAN
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');

Route::get('/laporan/edit/{id_transaksi}', [LaporanController::class, 'edit'])->name('laporan.edit');
Route::put('/laporan/update/{id_transaksi}', [LaporanController::class, 'update'])->name('laporan.update');
Route::delete('/laporan/hapus/{id_transaksi}', [LaporanController::class, 'destroy'])->name('laporan.destroy');

// =============================================================
// 🟢 ADMIN LOGIN BY CODE (tanpa ubah struktur login utama)
// =============================================================
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// 🔹 Verifikasi kode admin (opsional: bisa dipakai untuk bypass)
Route::post('/admin/verify', function (Request $request) {
    if ($request->input('admin_code') === 'admin123') {
        session(['is_admin' => true]);
        return redirect()->route('admin.reset_password')->with('success', 'Berhasil masuk sebagai admin.');
    }
    return back()->withErrors(['admin_code' => 'Kode admin salah.']);
})->name('admin.verify');

// =============================================================
// 🔹 ADMIN RESET PASSWORD (hanya admin bisa akses)
// =============================================================
Route::get('/admin/reset-password', [AdminController::class, 'showResetPage'])->name('admin.reset_password');
Route::post('/admin/reset-password', [AdminController::class, 'resetUserPassword'])->name('admin.reset_password.post');
Route::post('/admin/reset-password/{id}', [AdminController::class, 'resetPassword'])->name('admin.resetPassword');

// =============================================================
// 🔹 USER RESET PASSWORD SENDIRI (via email/session token)
// =============================================================
Route::get('/buat-password-baru', [ResetPasswordController::class, 'showForm'])->name('password.new');
Route::post('/buat-password-baru', [ResetPasswordController::class, 'updatePassword'])->name('password.update');
