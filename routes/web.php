<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransWebhookController;


// ── PUBLIC ROUTES ──────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog Item
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Paket
Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket/{slug}', [PackageController::class, 'show'])->name('packages.show');

// ── AUTH ROUTES ────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── AUTHENTICATED ROUTES ───────────────────────────────
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/keranjang/{key}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/booking-saya/{code}/bayar', [BookingController::class, 'pay'])->name('bookings.pay');


    // Checkout & Booking
    Route::get('/checkout', [BookingController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [BookingController::class, 'store'])->name('checkout.store');

    // My Bookings
    Route::get('/booking-saya', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking-saya/{code}', [BookingController::class, 'show'])->name('bookings.show');

    // Di luar middleware auth (webhook dari Midtrans):
    Route::post('/webhook/midtrans', [MidtransWebhookController::class, 'handle'])
        ->name('webhook.midtrans');
});
