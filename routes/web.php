<?php
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\PelangganAuthController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TarifController;

/* ================= ADMIN AUTH (TANPA MIDDLEWARE) ================= */
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login.form');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login');

});

/* ================= ADMIN PROTECTED ================= */
Route::prefix('admin')
    ->middleware('admin')
    ->group(function () {

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/dashboard', function () {
        return view('auth.admin.dashboard');
    })->name('admin.dashboard');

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
});


/* ================= PELANGGAN ================= */
Route::get('/login', [PelangganAuthController::class, 'showLogin'])->name('pelanggan.login.form');
Route::post('/login', [PelangganAuthController::class, 'login'])->name('pelanggan.login');
Route::post('/logout', [PelangganAuthController::class, 'logout'])->name('pelanggan.logout');
Route::middleware('auth:pelanggan')->get('/dashboard', function () {
    return view('auth.pelanggan.dashboard');
})->name('pelanggan.dashboard');
