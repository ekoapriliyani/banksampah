<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PenjemputanController;

/*
|--------------------------------------------------------------------------
| PUBLIC (LANDING PAGE)
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('home'))->name('home');
Route::get('/tentang', fn () => view('tentang'))->name('tentang');
Route::get('/kontak', fn () => view('kontak'))->name('kontak');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('nasabah', NasabahController::class);
    Route::resource('jenis-sampah', JenisSampahController::class);
    Route::resource('transaksi', TransaksiController::class);

    Route::get('/laporan', [TransaksiController::class, 'laporan'])
        ->name('laporan');

    Route::get('/laporan-pdf', [TransaksiController::class, 'exportPdf'])
        ->name('laporan.pdf');

    // ========================
    // PENJEMPUTAN ADMIN
    // ========================
    Route::get('/penjemputan', [PenjemputanController::class, 'adminIndex'])
        ->name('admin.penjemputan');

    Route::post('/penjemputan/{id}/update', [PenjemputanController::class, 'updateStatus'])
        ->name('admin.penjemputan.update');

    // 🔥 TAMBAHAN DELETE
    Route::delete('/penjemputan/{id}', [PenjemputanController::class, 'destroy'])
        ->name('admin.penjemputan.delete');
});


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::prefix('user')->group(function () {

        Route::get('/dashboard', [UserController::class, 'dashboard'])
            ->name('user.dashboard');

        Route::get('/transaksi', [UserController::class, 'transaksi'])
            ->name('user.transaksi');

        Route::get('/penjemputan', [PenjemputanController::class, 'index'])
            ->name('user.penjemputan');

        Route::get('/penjemputan/create', [PenjemputanController::class, 'create'])
            ->name('user.penjemputan.create');

        Route::post('/penjemputan', [PenjemputanController::class, 'store'])
            ->name('user.penjemputan.store');
    });
});


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| AUTH (LOGIN, REGISTER, LOGOUT)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';