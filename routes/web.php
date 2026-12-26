<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// الصفحات الثابتة
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/faq', 'pages.faq')->name('faq');

// المنتجات
Route::get('/products/category/{name}', [ProductController::class, 'category'])
    ->whereIn('name', array_keys(ProductController::CATEGORIES))
    ->name('products.category');

Route::resource('products', ProductController::class)->only(['index', 'show']);

// أي رابط غير معرف
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');
