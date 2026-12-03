<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceBookingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn() => view('dashboard'))->name('dashboard');
    Route::view('/style-guide', 'style-guide')->name('style-guide');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Every logged-in user can only see/edit their OWN profile.
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Modul 3: Pemesanan Servis Laptop
    Route::get('/bookings', [ServiceBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [ServiceBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [ServiceBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [ServiceBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/reschedule', [ServiceBookingController::class, 'reschedule'])->name('bookings.reschedule');
    Route::patch('/bookings/{booking}/cancel', [ServiceBookingController::class, 'cancel'])->name('bookings.cancel');

    // Placeholder sementara untuk link sidebar sebelum modul rekan tim di-merge
    Route::middleware('role:customer,admin')->group(function () {
        Route::get('/laptops', fn() => redirect()->route('bookings.index'))->name('laptops.index');
        Route::get('/service-tracking', fn() => redirect()->route('bookings.index'))->name('tracking.index');
    });

    // Admin only: manage all users.
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });
});
