<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Konsumen\OrderController;
use App\Http\Controllers\Mitra\ProductController;
use App\Http\Controllers\Mitra\OrderController as MitraOrderController;

Route::get('/', function () {
    return view('welcome');
});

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

Route::middleware(['auth', 'role:konsumen'])->get('/konsumen', fn() => view('konsumen.dashboard'))->name('konsumen.dashboard');
Route::middleware(['auth', 'role:mitra'])->get('/mitra', fn() => view('mitra.dashboard'))->name('mitra.dashboard');
Route::middleware(['auth', 'role:admin'])->get('/admin', fn() => view('admin.dashboard'))->name('admin.dashboard');
Route::middleware(['auth', 'role:mitra'])->prefix('mitra')->name('mitra.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::get('orders', [MitraOrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}', [MitraOrderController::class, 'update'])->name('orders.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/jelajahi', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('catalog.show');
});

Route::middleware(['auth', 'role:konsumen'])->prefix('konsumen')->name('konsumen.')->group(function () {
    Route::post('/produk/{product}/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
});

require __DIR__ . '/auth.php';
