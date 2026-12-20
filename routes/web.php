<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});


Route::view('/faq', 'pages.faq')->name('faq');

Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::get('/products/category/{name}', [ProductController::class, 'byCategory'])
    ->whereIn('name', ['espresso', 'filter', 'beans'])
    ->name('products.category');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
