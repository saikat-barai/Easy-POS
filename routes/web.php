<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [LoginController::class, 'index'])->name('admin.login');
Route::post('/login', [LoginController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::middleware('auth.check')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/live', [DashboardController::class, 'live'])->name('admin.dashboard.live');

    Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');

    Route::get('/menu', [MenuController::class, 'index'])->name('admin.menu');
    Route::get('/menu/list', [MenuController::class, 'list'])->name('admin.menu.list');
    Route::post('/menu/store', [MenuController::class, 'store'])->name('admin.menu.store');
    Route::post('/menu/update/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
    Route::post('/menu/delete/{id}', [MenuController::class, 'destroy'])->name('admin.menu.delete');
    Route::post('/menu/status/{id}', [MenuController::class, 'toggleStatus'])->name('admin.menu.status');

    Route::get('/order', [OrderController::class, 'index'])->name('admin.order');
    Route::get('/order/list', [OrderController::class, 'list'])->name('admin.order.list');
    Route::post('/order/store', [OrderController::class, 'store'])->name('admin.order.store');
    Route::post('/order/delete/{id}', [OrderController::class, 'destroy'])->name('admin.order.delete');
    Route::get('/pos', [PosController::class, 'index'])->name('admin.pos');
});
