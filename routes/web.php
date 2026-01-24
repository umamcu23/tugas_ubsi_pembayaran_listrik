<?php
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\PelangganAuthController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PenggunaanController;

/* ================= ADMIN AUTH (TANPA MIDDLEWARE) ================= */
Route::prefix('/')->group(function () {
    Route::get('/', [AdminAuthController::class, 'showLogin'])->name('admin.login.form');
    Route::post('/', [AdminAuthController::class, 'login'])->name('admin.login');

});

/* ================= ADMIN PROTECTED ================= */
Route::prefix('admin')
    ->middleware('admin')
    ->group(function () {

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan.index');
    Route::get('/pelanggan/data', [PelangganController::class, 'data'])->name('admin.pelanggan.data');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('admin.pelanggan.store');
    Route::get('/pelanggan/{id}', [PelangganController::class, 'edit'])->name('admin.pelanggan.edit');
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('admin.pelanggan.update');
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('admin.pelanggan.destroy');

    // CRUD Tarif
    Route::get('/tarif', [TarifController::class, 'index'])->name('admin.tarif.index');
    Route::get('/tarif/data', [TarifController::class, 'data'])->name('admin.tarif.data');
    Route::post('/tarif', [TarifController::class, 'store'])->name('admin.tarif.store');
    Route::get('/tarif/{id}', [TarifController::class, 'edit'])->name('admin.tarif.edit');
    Route::put('/tarif/update/{id}', [TarifController::class, 'update'])->name('admin.tarif.update');
    Route::delete('/tarif/{id}', [TarifController::class, 'destroy'])->name('admin.tarif.destroy');


    // CRUD Penggunaan
    Route::get('/penggunaan', [PenggunaanController::class, 'index'])->name('admin.penggunaan.index');
    Route::get('/penggunaan/data', [PenggunaanController::class, 'data'])->name('admin.penggunaan.data');
    Route::post('/penggunaan', [PenggunaanController::class, 'store'])->name('admin.penggunaan.store');
    Route::get('/penggunaan/{id}', [PenggunaanController::class, 'edit'])->name('admin.penggunaan.edit');
    Route::put('/penggunaan/update/{id}', [PenggunaanController::class, 'update'])->name('admin.penggunaan.update');
    Route::delete('/penggunaan/{id}', [PenggunaanController::class, 'destroy'])->name('admin.penggunaan.destroy');


    // CRUD Tagihan
    Route::post('/tagihan/bayar/{id}', [TagihanController::class, 'bayar']);
    Route::get('/tagihan', [TagihanController::class, 'index'])->name('admin.tagihan.index');
    Route::get('/tagihan/data', [TagihanController::class, 'data'])->name('admin.tagihan.data');
    Route::get('/tagihan/{id}', [TagihanController::class, 'show']);
    Route::post('/tagihan', [TagihanController::class, 'store'])->name('admin.tagihan.store');
    Route::get('/tagihan/{id}', [TagihanController::class, 'edit'])->name('admin.tagihan.edit');
    Route::put('/tagihan/update/{id}', [TagihanController::class, 'update'])->name('admin.tagihan.update');
    Route::delete('/tagihan/{id}', [TagihanController::class, 'destroy'])->name('admin.tagihan.destroy');


    // CRUD Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('admin.pembayaran.index');
    Route::get('/pembayaran/data', [PembayaranController::class, 'data'])->name('admin.pembayaran.data');
    Route::get('/pembayaran/cetak/{id}', [PembayaranController::class, 'cetak'])->name('admin.pembayaran.cetak');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('admin.pembayaran.store');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'edit'])->name('admin.pembayaran.edit');
    Route::put('/pembayaran/update/{id}', [PembayaranController::class, 'update'])->name('admin.pembayaran.update');
    Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('admin.pembayaran.destroy');

});

