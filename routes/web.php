<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrandProductController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/trang-chu', [HomeController::class, 'index'])->name('home');
Route::get('/danh-muc-san-pham/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/thuong-hieu-san-pham/{slug}', [HomeController::class, 'brand'])->name('brand.show');

Route::view('/product', 'pages.product')->name('product');
Route::view('/news', 'pages.news')->name('news');
Route::view('/contact', 'pages.contact')->name('contact');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.login');
Route::post('/admin-dashboard', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')->name('admin.authenticate');

Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::controller(CategoryProductController::class)->name('admin.categories.')->group(function () {
        Route::get('/all-category-product', 'index')->name('index');
        Route::get('/add-category-product', 'create')->name('create');
        Route::post('/save-category-product', 'store')->name('store');
        Route::get('/edit-category-product/{category}', 'edit')->name('edit');
        Route::patch('/update-category-product/{category}', 'update')->name('update');
        Route::patch('/status-category-product/{category}', 'updateStatus')->name('status');
        Route::delete('/delete-category-product/{category}', 'destroy')->name('destroy');
    });

    Route::controller(BrandProductController::class)->name('admin.brands.')->group(function () {
        Route::get('/all-brand-product', 'index')->name('index');
        Route::get('/add-brand-product', 'create')->name('create');
        Route::post('/save-brand-product', 'store')->name('store');
        Route::patch('/status-brand-product/{brand}', 'updateStatus')->name('status');
        Route::get('/edit-brand-product/{brand}', 'edit')->name('edit');
        Route::patch('/update-brand-product/{brand}', 'update')->name('update');
        Route::delete('/delete-brand-product/{brand}', 'destroy')->name('destroy');
    });
});
