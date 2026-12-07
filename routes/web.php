<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');
// Master Role
Route::middleware(['auth', 'can:manage-roles'])->group(function () {

    Route::resource('roles', RoleController::class)
        ->except(['show']);

});

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::middleware(['auth', 'can:manage-master-data'])->group(function () {

    Route::resource('kategori-layanan', KategoriLayananController::class);

});