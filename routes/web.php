<?php

use App\Http\Controllers\PhilosophyController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\User;

// Route::inertia('/', 'Welcome')->name('home');

Route::get('/about', function () {
    return Inertia::render('About');
});

Route::get('/', function () {
    // Auth::login(User::find(1));
    return Inertia::render('Home', ['user' => 'bruuh']);
});

Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/philosophy', [PhilosophyController::class, 'index'])->name('philosophy');
