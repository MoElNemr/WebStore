<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/products', function () {
    return view('admin.products');
})->name('products');
Route::get('/orders', function () {
    return view('admin.orders');
})->name('orders');
