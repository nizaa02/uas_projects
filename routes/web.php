<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Halaman Utama QRISS
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Halaman yang Membutuhkan Login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Data UMKM
    Route::resource(
        'businesses',
        BusinessController::class
    );

    // Kategori Produk
    Route::resource(
        'businesses.categories',
        CategoryController::class
    )->except(['show']);

    Route::middleware('auth')->group(function () {
        Route::resource('businesses', BusinessController::class);
    });

});

/*
|--------------------------------------------------------------------------
| Login, Register, dan Autentikasi
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
