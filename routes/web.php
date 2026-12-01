<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman pengunjung
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{news:slug}', [HomeController::class, 'show'])->name('news.show');
Route::get('/kategori/{category:slug}', [HomeController::class, 'category'])->name('category.show');

// Login admin (hanya untuk tamu / belum login)
Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Admin (wajib login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('news', NewsController::class)->except('show');
});