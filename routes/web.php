<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Katalog Varian Kartu (Halaman Utama)
Route::get('/', [CardController::class, 'index'])->name('cards.index');

// Form Pemesanan Custom E-Money
Route::get('/order/{card}', [OrderController::class, 'create'])->name('orders.create');
Route::post('/order', [OrderController::class, 'store'])->name('orders.store');

// Detail / Ringkasan Pesanan
Route::get('/order/status/{order_number}', [OrderController::class, 'show'])->name('orders.show');