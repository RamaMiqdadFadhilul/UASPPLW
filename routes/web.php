<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisPropertiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelaksanaanPekerjaanController;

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

// T4 - Pelaksanaan Pekerjaan Petugas
Route::middleware([
    'auth',
    'can:perform-service',
])->prefix('petugas/pekerjaan')
    ->name('petugas.pekerjaan.')
    ->group(function () {

        Route::get('/', [
            PelaksanaanPekerjaanController::class,
            'index'
        ])->name('index');

        Route::get('/{penugasan}', [
            PelaksanaanPekerjaanController::class,
            'show'
        ])->whereNumber('penugasan')
            ->name('show');

        Route::post('/{penugasan}/respond', [
            PelaksanaanPekerjaanController::class,
            'respond'
        ])->whereNumber('penugasan')
            ->name('respond');

        Route::post('/{penugasan}/depart', [
            PelaksanaanPekerjaanController::class,
            'depart'
        ])->whereNumber('penugasan')
            ->name('depart');

        Route::post('/{penugasan}/start', [
            PelaksanaanPekerjaanController::class,
            'start'
        ])->whereNumber('penugasan')
            ->name('start');

        Route::post('/{penugasan}/finish', [
            PelaksanaanPekerjaanController::class,
            'finish'
        ])->whereNumber('penugasan')
            ->name('finish');

        Route::get('/{penugasan}/foto/{foto}', [
            PelaksanaanPekerjaanController::class,
            'photo'
        ])->whereNumber(['penugasan', 'foto'])
            ->name('photo');

    });