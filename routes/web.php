<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman pengunjung
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{news:slug}', [HomeController::class, 'show'])->name('news.show');
Route::get('/kategori/{category:slug}', [HomeController::class, 'category'])->name('category.show');

// Admin (sementara tanpa login, hanya untuk tugas)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('news', NewsController::class)->except('show');
});