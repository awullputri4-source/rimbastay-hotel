<?php

use App\Http\Controllers\Admin\AddonController as AdminAddonController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CabinController as AdminCabinController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CabinController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cabins', [CabinController::class, 'index'])->name('cabins.index');
Route::get('/cabins/{cabin:slug}', [CabinController::class, 'show'])->name('cabins.show');
Route::get('/vouchers/check', [BookingController::class, 'checkVoucher'])->name('vouchers.check');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Guest & Booking Routes
Route::middleware('auth')->group(function () {
    Route::post('/cabins/{cabin:slug}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking:booking_code}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking:booking_code}/payment', [BookingController::class, 'uploadPayment'])->name('bookings.payment.upload');
    Route::get('/bookings/{booking:booking_code}/voucher', [BookingController::class, 'voucher'])->name('bookings.voucher');
    Route::patch('/bookings/{booking:booking_code}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking:booking_code}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('cabins', AdminCabinController::class)->except(['show']);

    Route::get('/addons', [AdminAddonController::class, 'index'])->name('addons.index');
    Route::post('/addons', [AdminAddonController::class, 'store'])->name('addons.store');
    Route::put('/addons/{addon}', [AdminAddonController::class, 'update'])->name('addons.update');
    Route::delete('/addons/{addon}', [AdminAddonController::class, 'destroy'])->name('addons.destroy');

    Route::get('/vouchers', [AdminVoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers', [AdminVoucherController::class, 'store'])->name('vouchers.store');
    Route::patch('/vouchers/{voucher}/toggle', [AdminVoucherController::class, 'toggle'])->name('vouchers.toggle');
    Route::delete('/vouchers/{voucher}', [AdminVoucherController::class, 'destroy'])->name('vouchers.destroy');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});
