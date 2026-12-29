
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\MejaController;

Route::get('/', [CustomerMenuController::class, 'index'])
    ->name('pelanggan.index');

Route::get('/menu/{menu}', [CustomerMenuController::class, 'show'])
    ->name('pelanggan.detail');

Route::resource('categories', CategoryController::class)
    ->except(['show']);

Route::resource('menus', MenuController::class);

Route::get('/api/menus', function () {
    return \App\Models\Menu::all();
});

Route::resource('meja', MejaController::class);