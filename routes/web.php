<?php
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\PelangganAuthController;
use App\Http\Controllers\Admin\PelangganController;

/* ================= ADMIN AUTH (TANPA MIDDLEWARE) ================= */
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login.form');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login');

});

/* ================= ADMIN PROTECTED ================= */
Route::prefix('admin')
    ->middleware('auth:admin')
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
});


/* ================= PELANGGAN ================= */
Route::get('/login', [PelangganAuthController::class, 'showLogin'])->name('pelanggan.login.form');
Route::post('/login', [PelangganAuthController::class, 'login'])->name('pelanggan.login');
Route::post('/logout', [PelangganAuthController::class, 'logout'])->name('pelanggan.logout');
Route::middleware('auth:pelanggan')->get('/dashboard', function () {
    return view('auth.pelanggan.dashboard');
})->name('pelanggan.dashboard');
