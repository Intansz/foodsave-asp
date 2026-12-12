<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Konsumen\OrderController;
use App\Http\Controllers\Mitra\ProductController;
use App\Http\Controllers\Mitra\OrderController as MitraOrderController;
use App\Http\Controllers\Admin\MerchantController as AdminMerchantController;
use App\Http\Controllers\Auth\MerchantRegistrationController;
use App\Http\Controllers\Mitra\DashboardController as MitraDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SettlementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mitra\TagihanController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    // Setelah login, arahkan pengguna ke halaman sesuai role.
    Route::get('/dashboard', function () {
        return match (auth()->user()->role?->role_name) {
            'admin' => redirect('/admin'),
            'mitra' => redirect('/mitra'),
            default => redirect('/konsumen'),
        };
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:konsumen'])->get('/konsumen', fn() => redirect('/'))->name('konsumen.dashboard');
Route::middleware(['auth', 'role:mitra'])->get('/mitra', [MitraDashboardController::class, 'index'])->name('mitra.dashboard');
Route::middleware(['auth', 'role:admin'])->get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::middleware(['auth', 'role:mitra'])->prefix('mitra')->name('mitra.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::get('orders', [MitraOrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}', [MitraOrderController::class, 'update'])->name('orders.update');
    Route::get('orders/{order}', [MitraOrderController::class, 'show'])->name('orders.show');
    Route::get('tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::get('tagihan/{periode}', [TagihanController::class, 'show'])->where('periode', '[0-9]{4}-(0[1-9]|1[0-2])')->name('tagihan.show');
    Route::post('tagihan/{periode}/bukti', [TagihanController::class, 'store'])->where('periode', '[0-9]{4}-(0[1-9]|1[0-2])')->name('tagihan.store');
});

// Katalog terbuka untuk tamu (CR-3). Memesan tetap wajib login sebagai konsumen.
Route::get('/jelajahi', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('catalog.show');

Route::middleware(['auth', 'role:konsumen'])->prefix('konsumen')->name('konsumen.')->group(function () {
    Route::post('/produk/{product}/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('merchants', [AdminMerchantController::class, 'index'])->name('merchants.index');
    Route::get('merchants/{merchant}', [AdminMerchantController::class, 'show'])->name('merchants.show');
    Route::patch('merchants/{merchant}', [AdminMerchantController::class, 'update'])->name('merchants.update');
    Route::get('settlement', [SettlementController::class, 'index'])->name('settlement.index');
    Route::get('settlement/{payment}', [SettlementController::class, 'show'])->whereNumber('payment')->name('settlement.show');
    Route::get('settlement/{payment}/bukti', [SettlementController::class, 'bukti'])->whereNumber('payment')->name('settlement.bukti');
    Route::patch('settlement/{payment}', [SettlementController::class, 'update'])->whereNumber('payment')->name('settlement.update');
});

Route::middleware('guest')->group(function () {
    Route::get('daftar-mitra', [MerchantRegistrationController::class, 'create'])->name('register.mitra');
    Route::post('daftar-mitra', [MerchantRegistrationController::class, 'store']);
});

require __DIR__ . '/auth.php';
