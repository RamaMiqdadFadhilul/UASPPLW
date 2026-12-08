<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisPropertiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PemesananController;

// Halaman Publik
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Admin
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

// Logout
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

    Route::resource(
        'kategori-layanan',
        KategoriLayananController::class
    );

    Route::resource(
        'layanan',
        LayananController::class
    );

    Route::resource(
        'jenis-properti',
        JenisPropertiController::class
    )
        ->parameters(['jenis-properti' => 'jenis_properti'])
        ->except(['show']);

});

// T1 - Transaksi Pemesanan Pelanggan
Route::middleware([
    'auth',
    'can:make-booking',
])->prefix('pemesanan')
    ->name('pemesanan.')
    ->group(function () {

        Route::get('/', [
            PemesananController::class,
            'index'
        ])->name('index');

        Route::get('/create', [
            PemesananController::class,
            'create'
        ])->name('create');

        Route::post('/', [
            PemesananController::class,
            'store'
        ])->name('store');

        Route::get('/{pemesanan}', [
            PemesananController::class,
            'show'
        ])->whereNumber('pemesanan')
            ->name('show');

    });