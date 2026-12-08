<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisPropertiController;
use App\Http\Controllers\LayananController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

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

// Master Role
Route::middleware(['auth', 'can:manage-roles'])->group(function () {

    Route::resource('roles', RoleController::class)
        ->except(['show']);

});

// Master Data
Route::middleware(['auth', 'can:manage-master-data'])->group(function () {

    Route::resource('kategori-layanan', KategoriLayananController::class);

    Route::resource('layanan', LayananController::class);

    Route::resource('jenis-properti', JenisPropertiController::class)
        ->parameters(['jenis-properti' => 'jenis_properti'])
        ->except(['show']);

});