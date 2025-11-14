<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login_view']);
Route::get('login', [AuthController::class, 'login_view'])->name('login');
Route::post('login/submit', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.home');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});

/* ========= ADMIN ========= */
Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    // MEJA (CRUD lengkap)
    Route::get('meja', [FeatureController::class, 'meja_index'])->name('feature.meja');
    Route::get('meja/create', [FeatureController::class, 'meja_create_view'])->name('meja.create');
    Route::post('meja', [FeatureController::class, 'meja_store'])->name('meja.store');
    Route::get('meja/{meja}/edit', [FeatureController::class, 'meja_edit_view'])->name('meja.edit');
    Route::put('meja/{meja}', [FeatureController::class, 'meja_update'])->name('meja.update');
    Route::delete('meja/{meja}', [FeatureController::class, 'meja_delete'])->name('meja.delete');
});

/* ===== ADMIN + WAITER ===== */
Route::middleware(['auth', 'role:admin,waiter'])->prefix('dashboard')->group(function () {
    // HIDANGAN / MENU (CRUD)
    Route::get('hidangan', [FeatureController::class, 'hidangan_index'])->name('feature.hidangan');
    Route::get('hidangan/create', [FeatureController::class, 'hidangan_create_view'])->name('hidangan.create');
    Route::post('hidangan', [FeatureController::class, 'hidangan_store'])->name('hidangan.store');
    Route::get('hidangan/{menu}/edit', [FeatureController::class, 'hidangan_edit_view'])->name('hidangan.edit');
    Route::put('hidangan/{menu}', [FeatureController::class, 'hidangan_update'])->name('hidangan.update');
    Route::delete('hidangan/{menu}', [FeatureController::class, 'hidangan_delete'])->name('hidangan.delete');
});

/* ========= WAITER ========= */
Route::middleware(['auth', 'role:waiter'])->prefix('dashboard')->group(function () {
    // PELANGGAN (sudah)
    Route::get('pelanggan', [FeatureController::class, 'pelanggan_index'])->name('feature.pelanggan');
    Route::get('pelanggan/create', [FeatureController::class, 'pelanggan_create_view'])->name('pelanggan.create');
    Route::post('pelanggan', [FeatureController::class, 'pelanggan_store'])->name('pelanggan.store');
    Route::get('pelanggan/{pelanggan}/edit', [FeatureController::class, 'pelanggan_edit_view'])->name('pelanggan.edit');
    Route::put('pelanggan/{pelanggan}', [FeatureController::class, 'pelanggan_update'])->name('pelanggan.update');
    Route::delete('pelanggan/{pelanggan}', [FeatureController::class, 'pelanggan_delete'])->name('pelanggan.delete');

    // “Taruh pelanggan di meja” (sudah)
    Route::patch('meja/{meja}/assign', [FeatureController::class, 'meja_assign_pelanggan'])->name('meja.assign');
    Route::patch('meja/{meja}/unassign', [FeatureController::class, 'meja_unassign_pelanggan'])->name('meja.unassign');

    // PESANAN (ORDER)
    Route::get('pesanan', [FeatureController::class, 'pesanan_index'])->name('feature.pesanan');
    Route::get('pesanan/create', [FeatureController::class, 'pesanan_create_view'])->name('pesanan.create');
    Route::post('pesanan', [FeatureController::class, 'pesanan_store'])->name('pesanan.store');
    Route::get('pesanan/{pesanan}/show', [FeatureController::class, 'pesanan_show'])->name('pesanan.show');
    Route::delete('pesanan/{pesanan}', [FeatureController::class, 'pesanan_delete'])->name('pesanan.delete');
});

/* ========= KASIR ========= */
Route::middleware(['auth', 'role:kasir'])->prefix('dashboard')->group(function () {
    // TRANSAKSI
    Route::get('transaksi', [FeatureController::class, 'transaksi_index'])->name('feature.transaksi');
    Route::get('transaksi/create/{pesanan}', [FeatureController::class, 'transaksi_create_view'])->name('transaksi.create');
    Route::post('transaksi/{pesanan}', [FeatureController::class, 'transaksi_store'])->name('transaksi.store');

    // --- CETAK ---
    Route::get('transaksi/{transaksi}/print', [FeatureController::class, 'transaksi_print'])->name('transaksi.print');              // struk per transaksi
    Route::get('transaksi/print', [FeatureController::class, 'transaksi_print_all'])->name('transaksi.print.all');                 // daftar transaksi (hari ini / rentang)
});

// ======== ADMIN + OWNER + WAITER (LAPORAN) ========
Route::middleware(['auth', 'role:admin,owner,waiter'])->prefix('dashboard')->group(function () {
    Route::get('laporan', [FeatureController::class, 'laporan_index'])->name('feature.laporan');
    Route::get('laporan/print', [FeatureController::class, 'laporan_print'])->name('feature.laporan.print'); // tetap di sini
});

