<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;

// Halaman Utama otomatis ke Login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'actionLogin'])->name('login.action');

// Halaman Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'actionRegister'])->name('register.action');

// Halaman Dashboard (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {

// Menggunakan DashboardController untuk mengatur logika role
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute CRUD Booking untuk Customer
Route::get('/customer/booking/buat', [BookingController::class, 'create'])->name('customer.booking.buat');
Route::post('/customer/booking/simpan', [BookingController::class, 'store'])->name('customer.booking.simpan');
Route::get('/customer/riwayat', [BookingController::class, 'indexCustomer'])->name('customer.riwayat');
});