<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', fn() => view('landing'))->name('landing');

// Auth Admin
Route::get('/admin/login', fn() => view('admin.auth.login'))->name('admin.login');


// Dashboard + Pages (cuma bisa diakses kalau udah login)
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/users', fn() => view('admin.users'))->name('admin.users');
    Route::get('/merchants', fn() => view('admin.merchants'))->name('admin.merchants');
    Route::get('/promos', fn() => view('admin.promos'))->name('admin.promos');
});
