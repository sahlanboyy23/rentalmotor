<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RenterController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated routes - Renter (Penyewa)
Route::middleware(['auth', 'role:renter'])->group(function () {
    Route::prefix('renter')->name('renter.')->group(function () {
        Route::get('/dashboard', [RenterController::class, 'dashboard'])->name('dashboard');
        Route::get('/search-motors', [RenterController::class, 'searchMotors'])->name('search-motors');
        Route::get('/rental-status', [RenterController::class, 'rentalStatus'])->name('rental-status');
        Route::get('/motor/{motor}', [RenterController::class, 'showMotor'])->name('motor-detail');
        Route::get('/motor/{motor}/booking', [RenterController::class, 'createBooking'])->name('create-booking');
        Route::post('/motor/{motor}/booking', [RenterController::class, 'storeBooking'])->name('store-booking');
        Route::get('/booking/{booking}', [RenterController::class, 'bookingDetail'])->name('booking-detail');
        Route::post('/booking/{booking}/payment', [RenterController::class, 'processPayment'])->name('process-payment');
        Route::get('/rental-history', [RenterController::class, 'rentalHistory'])->name('rental-history');
        Route::get('/report', [RenterController::class, 'report'])->name('report');
    });
});

// Authenticated routes - Owner (Pemilik)
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
        Route::get('/motor-status', [OwnerController::class, 'motorStatus'])->name('motor-status');
        Route::get('/motors', [OwnerController::class, 'motorsList'])->name('motors-list');
        Route::get('/motors/create', [OwnerController::class, 'createMotor'])->name('create-motor');
        Route::post('/motors', [OwnerController::class, 'storeMotor'])->name('store-motor');
        Route::get('/motors/{motor}/edit', [OwnerController::class, 'editMotor'])->name('edit-motor');
        Route::put('/motors/{motor}', [OwnerController::class, 'updateMotor'])->name('update-motor');
        Route::get('/motors/{motor}', [OwnerController::class, 'motorDetail'])->name('motor-detail');
        Route::post('/motors/{motor}/status', [OwnerController::class, 'updateMotorStatus'])->name('update-motor-status');
        Route::get('/motors/{motor}/rentals', [OwnerController::class, 'rentalStatus'])->name('rental-status');
        Route::get('/profit-report', [OwnerController::class, 'profitReport'])->name('profit-report');
        Route::get('/report', [OwnerController::class, 'report'])->name('report');
    });
});

// Admin routes (auto-login admin, no manual login required)
Route::middleware(['autoadmin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Motor verification
        Route::get('/motors/verification', [AdminController::class, 'motorVerification'])->name('motor-verification');
        Route::post('/motors/{motor}/approve', [AdminController::class, 'approveMotor'])->name('approve-motor');
        Route::post('/motors/{motor}/reject', [AdminController::class, 'rejectMotor'])->name('reject-motor');
        
        // Rental rates management
        Route::get('/rental-rates', [AdminController::class, 'rentalRates'])->name('rental-rates');
        Route::post('/motors/{motor}/rates', [AdminController::class, 'setRentalRate'])->name('set-rental-rate');
        
        // Booking management
        Route::get('/bookings', [AdminController::class, 'bookingManagement'])->name('booking-management');
        Route::post('/bookings/{booking}/confirm', [AdminController::class, 'confirmBooking'])->name('confirm-booking');
        Route::post('/bookings/{booking}/confirm-return', [AdminController::class, 'confirmReturn'])->name('confirm-return');
        Route::post('/bookings/{booking}/cancel', [AdminController::class, 'cancelBooking'])->name('cancel-booking');
        
        // Payment & profit management
        Route::get('/payments', [AdminController::class, 'paymentManagement'])->name('payment-management');
        Route::post('/payments/{payment}/confirm', [AdminController::class, 'confirmPayment'])->name('confirm-payment');
        Route::post('/profit/{profitSharing}/pay', [AdminController::class, 'payOwner'])->name('pay-owner');
        
        // Reports
        Route::get('/rental-report', [AdminController::class, 'rentalReport'])->name('rental-report');
        Route::get('/income-report', [AdminController::class, 'incomeReport'])->name('income-report');
        Route::get('/system-report', [AdminController::class, 'systemReport'])->name('system-report');
    });
});

// Legacy routes (keep for backward compatibility)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('motors', MotorController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('payments', PaymentController::class)->only(['index', 'store', 'destroy']);
});

