<?php

use Illuminate\Support\Facades\Route;

// Rute Publik (Customer)
Route::get('/', 'HomeController@index')->name('home');
Route::get('/produk/{slug}', 'HomeController@show')->name('product.show');
Route::post('/order', 'OrderController@store')->name('order.store');
Route::get('/pembayaran/{order_code}', 'OrderController@payment')->name('order.payment');
Route::post('/pembayaran/{order_code}/upload', 'OrderController@uploadProof')->name('order.uploadProof');

// Rute Autentikasi Admin
Route::get('/login', 'AuthController@showLogin')->name('login')->middleware('guest');
Route::post('/login', 'AuthController@login')->name('login.post')->middleware('guest');
Route::post('/logout', 'AuthController@logout')->name('logout')->middleware('auth');

// Rute Admin (Dilindungi Middleware Auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', 'AdminOrderController@dashboard')->name('dashboard');
    
    // CRUD Produk (Kompatibel Laravel 5.4/5.5)
    Route::resource('products', 'AdminProductController', ['except' => ['show']]);
    
    // Manajemen Pesanan
    Route::get('/orders', 'AdminOrderController@index')->name('orders.index');
    Route::patch('/orders/{order}/status', 'AdminOrderController@updateStatus')->name('orders.updateStatus');
});