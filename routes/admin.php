<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [App\Http\Controllers\Backend\ProductController::class, 'index'])->name('index');
    Route::post('/store', [App\Http\Controllers\Backend\ProductController::class, 'store'])->name('store');
    Route::put('/update/{product}', [App\Http\Controllers\Backend\ProductController::class, 'update'])->name('update');
    Route::delete('/delete/{product}', [App\Http\Controllers\Backend\ProductController::class, 'destroy'])->name('destroy');
});

Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [App\Http\Controllers\Backend\CategoryController::class, 'index'])->name('index');
    Route::post('/store', [App\Http\Controllers\Backend\CategoryController::class, 'store'])->name('store');
    Route::put('/update/{category}', [App\Http\Controllers\Backend\CategoryController::class, 'update'])->name('update');
    Route::delete('/delete/{category}', [App\Http\Controllers\Backend\CategoryController::class, 'destroy'])->name('destroy');
});

Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [App\Http\Controllers\Backend\OrderController::class, 'index'])->name('index');
    Route::post('/store', [App\Http\Controllers\Backend\OrderController::class, 'store'])->name('store');
    Route::put('/update/{order}', [App\Http\Controllers\Backend\OrderController::class, 'update'])->name('update');
    Route::delete('/delete/{order}', [App\Http\Controllers\Backend\OrderController::class, 'destroy'])->name('destroy');
});
