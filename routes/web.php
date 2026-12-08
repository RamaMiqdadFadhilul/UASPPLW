<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\JenisPropertiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', fn () => view('dashboard'));
Route::resource('kategori-layanan', KategoriLayananController::class);

use App\Http\Controllers\LayananController;

Route::resource('layanan', LayananController::class);

Route::resource('kategori-layanan', KategoriLayananController::class);

if (app()->environment('local')) {
    Route::resource('jenis-properti', JenisPropertiController::class)
        ->parameters(['jenis-properti' => 'jenis_properti'])
        ->except(['show']);
}
