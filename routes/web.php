<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use jeremykenedy\LaravelLogger\App\Http\Controllers\LaravelLoggerController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('backend.pages.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth', 'verified')->group(function () {
    Route::get('user-logout', [UserController::class, 'logout'])->name('user-logout');
    Route::get('/user-profile', [UserController::class, 'profileEdit'])->name('user-profile.edit');
    Route::put('/user-profile/{id}', [UserController::class, 'profileUpdate'])->name('user-profile.update');

    // All Roles Route
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:role-menu|role-list')->name('roles.index');
    Route::get('/roles/create', [RoleController::class, 'create'])->middleware('permission:role-create')->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:role-create')->name('roles.store');
    Route::get('/roles/{id}/edit', [RoleController::class, 'edit'])->middleware('permission:role-edit')->name('roles.edit');
    Route::put('/roles/{id}/update', [RoleController::class, 'update'])->middleware('permission:role-edit')->name('roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->middleware('permission:role-delete')->name('roles.destroy');

    // All User Routes
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:user-menu|user-list')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:user-create')->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->middleware('permission:user-create')->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->middleware('permission:user-edit')->name('users.edit');
    Route::put('/users/{id}/update', [UserController::class, 'update'])->middleware('permission:user-edit')->name('users.update');
    Route::delete('/users/{id}/delete', [UserController::class, 'destroy'])->middleware('permission:user-delete')->name('users.destroy');

    // Products Routes
    Route::get('/products', [ProductController::class, 'index'])->middleware('permission:product-menu|product-list')->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->middleware('permission:product-create')->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->middleware('permission:product-create')->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->middleware('permission:product-edit')->name('products.edit');
    Route::put('/products/{id}/update', [ProductController::class, 'update'])->middleware('permission:product-edit')->name('products.update');
    Route::delete('/products/{id}/delete', [ProductController::class, 'destroy'])->middleware('permission:product-delete')->name('products.destroy');

    // Activity Log
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->middleware('permission:activity-log')->name('activity-log.index');
});

require __DIR__ . '/auth.php';
