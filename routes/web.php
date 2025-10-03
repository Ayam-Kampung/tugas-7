<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProductController;

Route::get('/', fn() => redirect()->route('products.index'));
Route::resource('products', ProductController::class)->except(['show']);


