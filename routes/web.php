<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'isGuru'])->prefix('guru')->name('guru.')->group(function (): void {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
});
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});