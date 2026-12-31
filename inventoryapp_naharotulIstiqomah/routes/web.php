<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

// Home -> diatur oleh DashboardController
Route::get('/', [DashboardController::class, 'home']);

// Register & Welcome -> diatur oleh FormController
Route::get('/register', [FormController::class, 'register']);
Route::post('/welcome', [FormController::class, 'welcome']);

// Jika /welcome dibuka langsung lewat browser (GET), arahkan ke halaman register
Route::get('/welcome', function () {
    return redirect()->route('register');
});

// Route::get('/master', function(){
//     return view('layouts.master');
// });