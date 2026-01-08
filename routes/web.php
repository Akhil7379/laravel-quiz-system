<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome')->name('welcome');
});

Route::get('/admin-login', [AdminController::class, 'login'])->name('admin-login');
Route::post('/admin-login', [AdminController::class, 'authenticate'])->name('authenticate');
Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin-dashboard');
Route::get('/admin-logout', [AdminController::class, 'logout'])->name('admin-logout');