<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

// Home -> diatur oleh DashboardController
Route::get('/', [DashboardController::class, 'home'])->name('home');

// Register & Welcome -> diatur oleh FormController
Route::get('/register', [FormController::class, 'register'])->name('register');
Route::post('/welcome', [FormController::class, 'welcome'])->name('welcome');

// Jika /welcome dibuka langsung lewat browser (GET), arahkan ke halaman register
Route::get('/welcome', function () {
    return redirect()->route('register');
});
