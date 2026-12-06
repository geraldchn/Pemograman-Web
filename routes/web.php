<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\PembayaranPenilaianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceTrackingController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ServiceBookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceUpdateController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Pembayaran: semua user (data sendiri), konfirmasi bayar oleh pelanggan, kelola oleh admin/admin bengkel.
    Route::get('/pembayaran', [PembayaranPenilaianController::class, 'pembayaranIndex'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranPenilaianController::class, 'storePembayaran'])->name('pembayaran.store');
    Route::patch('/pembayaran/{pembayaran}/konfirmasi', [PembayaranPenilaianController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
    Route::middleware('role:admin,admin_bengkel')->group(function () {
        Route::put('/pembayaran/{pembayaran}', [PembayaranPenilaianController::class, 'updatePembayaran'])->name('pembayaran.update');
        Route::patch('/pembayaran/{pembayaran}/status', [PembayaranPenilaianController::class, 'updateStatusPembayaran'])->name('pembayaran.status');
        Route::delete('/pembayaran/{pembayaran}', [PembayaranPenilaianController::class, 'destroyPembayaran'])->name('pembayaran.destroy');
    });

    Route::get('/penilaian', [PembayaranPenilaianController::class, 'penilaianIndex'])->name('penilaian.index');
    Route::post('/penilaian', [PembayaranPenilaianController::class, 'storePenilaian'])->name('penilaian.store');
    Route::put('/penilaian/{penilaian}', [PembayaranPenilaianController::class, 'updatePenilaian'])->name('penilaian.update');
    Route::delete('/penilaian/{penilaian}', [PembayaranPenilaianController::class, 'destroyPenilaian'])->name('penilaian.destroy');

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

    // Service progress per laptop: customers see their own laptops, admin sees all.
    // Service progress per laptop
    Route::middleware('role:customer,admin')->group(function () {
        Route::get('/laptops', [LaptopController::class, 'index'])->name('laptops.index');
    });

    // Progres servis: customer (laptop sendiri), admin (semua), admin bengkel (booking di bengkelnya).
    Route::middleware('role:customer,admin,admin_bengkel')->group(function () {
        Route::get('/service-tracking', [ServiceTrackingController::class, 'index'])->name('tracking.index');
        Route::get('/laptops/{laptop}', [LaptopController::class, 'show'])->whereNumber('laptop')->name('laptops.show');
    });

    // Customers register and maintain their own laptops (specs, photo).
    // Admin is a super user: acts as a customer too, and can manage any laptop.
    Route::middleware('role:customer,admin')->group(function () {
        Route::get('/laptops/create', [LaptopController::class, 'create'])->name('laptops.create');
        Route::post('/laptops', [LaptopController::class, 'store'])->name('laptops.store');
        Route::get('/laptops/{laptop}/edit', [LaptopController::class, 'edit'])->whereNumber('laptop')->name('laptops.edit');
        Route::put('/laptops/{laptop}', [LaptopController::class, 'update'])->whereNumber('laptop')->name('laptops.update');
        Route::delete('/laptops/{laptop}', [LaptopController::class, 'destroy'])->whereNumber('laptop')->name('laptops.destroy');
    });

    // Admin dan admin bengkel (bengkelnya sendiri): tambah update / ubah catatan terakhir / hapus update terakhir.
    Route::middleware('role:admin,admin_bengkel')->prefix('bookings/{booking}/updates')->scopeBindings()->group(function () {
        Route::post('/', [ServiceUpdateController::class, 'store'])->name('updates.store');
        Route::put('/{update}', [ServiceUpdateController::class, 'update'])->name('updates.update');
        Route::delete('/{update}', [ServiceUpdateController::class, 'destroy'])->name('updates.destroy');
    });

    // Admin only: manage all users.
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });

    // Modul 1: Pengelolaan Profil Bengkel
    Route::middleware('role:admin,admin_bengkel')->group(function () {
        Route::resource('bengkels', BengkelController::class)->except('show');
        Route::patch('/bengkels/{bengkel}/toggle-status', [BengkelController::class, 'toggleStatus'])->name('bengkels.toggle-status');
    });
    Route::get('/bengkels/{bengkel}', [BengkelController::class, 'show'])->whereNumber('bengkel')->name('bengkels.show');

    // Modul 2: Katalog Bengkel & Layanan (lihat: semua user, kelola: admin)
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::middleware('role:admin,admin_bengkel')->group(function () {
        Route::resource('services', ServiceController::class)->except(['index', 'show']);
        Route::get('/services/bengkel/{bengkel}/create', [ServiceController::class, 'createForBengkel'])->name('services.create.bengkel');
        Route::post('/services/bengkel/{bengkel}', [ServiceController::class, 'storeForBengkel'])->name('services.store.bengkel');
    });
    Route::get('/services/{bengkel}', [ServiceController::class, 'show'])->whereNumber('bengkel')->name('services.show');
});
