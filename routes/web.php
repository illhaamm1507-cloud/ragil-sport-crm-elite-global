<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RetainingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/testimoni', [RetainingController::class, 'testimonials'])->name('testimonials.index');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartOrderController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah', [CartOrderController::class, 'add'])->name('cart.add');
    Route::delete('/keranjang/{key}', [CartOrderController::class, 'remove'])->name('cart.remove');
    Route::post('/keranjang/checkout', [CartOrderController::class, 'checkout'])->name('cart.checkout');

    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/testimoni', [RetainingController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::get('/pengaduan', [RetainingController::class, 'complaints'])->name('complaints.index');
    Route::post('/pengaduan', [RetainingController::class, 'storeComplaint'])->name('complaints.store');
});

Route::middleware(['auth', 'role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/produk', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::patch('/pesanan/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::patch('/pengaduan/{complaint}', [AdminController::class, 'replyComplaint'])->name('complaints.reply');
    Route::post('/promo', [AdminController::class, 'storePromo'])->name('promos.store');
});
