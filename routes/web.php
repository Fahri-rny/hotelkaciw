<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController; // Tambahkan ini
use App\Http\Controllers\ReservationController;
// Halaman utama untuk semua pengguna (Guest dan Auth)
Route::get('/', [RoomController::class, 'userIndex'])->name('home');

// Route untuk otentikasi (dilindungi dari user yang sudah login)
Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);

    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Rute untuk user biasa
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Rute untuk admin
    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');

        // CRUD untuk Kamar
        Route::prefix('admin/rooms')->name('admin.rooms.')->controller(App\Http\Controllers\Admin\RoomController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{room}/edit', 'edit')->name('edit');
            Route::put('/{room}', 'update')->name('update');
            Route::delete('/{room}', 'destroy')->name('destroy');
        });
    });
    // Rute untuk reservasi kamar (harus login)
    Route::middleware('auth')->group(function () {
        Route::get('/rooms/{room}/reserve', [ReservationController::class, 'create'])->name('reservations.create');
        Route::post('/rooms/{room}/reserve', [ReservationController::class, 'store'])->name('reservations.store');
    });
});
