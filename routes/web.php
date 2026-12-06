<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', fn () => view('dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::middleware(['auth', 'can:manage-roles'])->group(function () {
    Route::resource('roles', RoleController::class)
        ->except(['show']);
});