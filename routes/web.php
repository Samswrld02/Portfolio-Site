<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhilosophyController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\User;

// Route::inertia('/', 'Welcome')->name('home');

Route::get('/about', function () {
    return Inertia::render('About');
});

Route::get('/', [HomeController::class, 'index']);

Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/philosophy', [PhilosophyController::class, 'index'])->name('philosophy');
Route::get('/Skills', [SkillsController::class, 'index']);
