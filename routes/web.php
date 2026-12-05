<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\JenisPropertiController;

if (app()->environment('local')) {
    Route::resource('jenis-properti', JenisPropertiController::class)
        ->parameters(['jenis-properti' => 'jenis_properti'])
        ->except(['show']);
}