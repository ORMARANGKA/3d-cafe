<?php

use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\AllMenuController;
use App\Http\Controllers\Admin\MenuCategoryController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('all-menus', [AllMenuController::class, 'index'])
            ->name('all-menus.index');

        Route::resource('categories', MenuCategoryController::class)
            ->except(['show', 'create', 'edit']);

        Route::resource('menus', MenuController::class)
            ->except(['show']);
    });