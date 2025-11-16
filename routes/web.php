<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\DataDiri;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\Kontak;


// -----------------------------
// Halaman Utama (Beranda)
// -----------------------------
Route::get('/', [Beranda::class, 'index'])->name('beranda');


// -----------------------------
// Admin Area
// -----------------------------
Route::prefix('admin')->name('admin.')->group(function () {

    // Login Admin
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Route yang butuh login admin
    Route::middleware(['auth', 'admin'])->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Users
        Route::resource('/users', UserController::class)->names([
            'index' => 'users.index',
            'create' => 'users.create',
            'store' => 'users.store',
            'edit' => 'users.edit',
            'update' => 'users.update',
            'destroy' => 'users.destroy',
        ]);

    });
});


// -----------------------------
// Halaman Data Diri
// -----------------------------
Route::get('/datadiri', [DataDiri::class, 'index'])->name('datadiri');


// -----------------------------
// CRUD Aktivitas
// -----------------------------
Route::resource('/aktivitas', AktivitasController::class)->names([
    'index'   => 'aktivitas',
    'create'  => 'aktivitas.create',
    'store'   => 'aktivitas.store',
    'edit'    => 'aktivitas.edit',
    'update'  => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
]);


// -----------------------------
// Halaman Kontak
// -----------------------------
Route::get('/kontak', [Kontak::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [Kontak::class, 'kirim'])->name('kontak.kirim');

