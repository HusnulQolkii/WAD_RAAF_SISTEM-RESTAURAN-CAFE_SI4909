<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerMenuController;
use Illuminate\Support\Facades\Route;

// ---------- Auth (guest) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ---------- HALAMAN PELANGGAN (publik) ----------
Route::get('/', [CustomerMenuController::class, 'index'])
    ->name('pelanggan.index');

Route::get('/menu/{menu}', [CustomerMenuController::class, 'show'])
    ->name('pelanggan.detail');

// ---------- Halaman yang wajib login ----------
Route::middleware('auth')->group(function () {

    // Modul supplier
    Route::prefix('{modul}')
        ->where(['modul' => 'supplier'])
        ->group(function () {
            Route::get('/', [CafeController::class, 'index'])->name('cafe.index');
            Route::get('/tambah', [CafeController::class, 'create'])->name('cafe.create');
            Route::post('/', [CafeController::class, 'store'])->name('cafe.store');
            Route::get('/{id}/edit', [CafeController::class, 'edit'])->whereNumber('id')->name('cafe.edit');
            Route::put('/{id}', [CafeController::class, 'update'])->whereNumber('id')->name('cafe.update');
            Route::delete('/{id}', [CafeController::class, 'destroy'])->whereNumber('id')->name('cafe.destroy');
        });

    // HALAMAN ADMIN
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('menus', MenuController::class);
});