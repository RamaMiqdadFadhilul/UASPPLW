<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriLayananController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', fn () => view('dashboard'));
Route::resource('kategori-layanan', KategoriLayananController::class);

use App\Http\Controllers\LayananController;

Route::resource('layanan', LayananController::class);