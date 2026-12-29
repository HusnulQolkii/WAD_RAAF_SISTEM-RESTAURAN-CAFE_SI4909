<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\AuthController;

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Halaman pelanggan
Route::get('/', [CustomerMenuController::class, 'index'])
    ->name('pelanggan.index');

Route::get('/menu/{menu}', [CustomerMenuController::class, 'show'])
    ->name('pelanggan.detail');

// Halaman yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('menus', MenuController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// API Menu
Route::get('/api/menus', function () {
    return \App\Models\Menu::all();
});

// Master Meja & Area
Route::resource('meja', MejaController::class);