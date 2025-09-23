<?php

use Illuminate\Support\Facades\Route;

// Include admin routes
require __DIR__.'/admin.php';

// Your other web routes...
Route::get('/', function () {
    return view('welcome');
});
