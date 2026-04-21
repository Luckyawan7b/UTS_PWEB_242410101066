<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;
use App\Http\Controllers\bukuController;

Route::get('/', [pageController::class, 'login'])->name('login');
Route::post('/login', [pageController::class, 'processLogin'])->name('login.process');
Route::get('/dashboard', [pageController::class, 'dashboard'])->name('dashboard');
Route::get('/pengelolaan', [pageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profile', [pageController::class, 'profile'])->name('profile');

