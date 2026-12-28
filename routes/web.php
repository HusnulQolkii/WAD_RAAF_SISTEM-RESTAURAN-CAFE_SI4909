<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::get('/', [CustomerMenuController::class, 'index'])
    ->name('pelanggan.index');

Route::get('/menu/{menu}', [CustomerMenuController::class, 'show'])
    ->name('pelanggan.detail');

Route::middleware('auth')->group(function () {

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('menus', MenuController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

Route::get('/api/menus', function () {
    return \App\Models\Menu::all();
});
