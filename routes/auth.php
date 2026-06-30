<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegistrationController;
use Illuminate\Support\Facades\Route;

// logging in routes and registration routes
Route::middleware(['guest'])->group(function () {
    // login routes
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);

    // registration routes
    Route::get('/register', [RegistrationController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationController::class, 'register']);
});

// logging out routes
Route::middleware(['auth'])->group(function () {
    // logging out
    Route::get('/logout', [LogoutController::class, 'logout']);
});
