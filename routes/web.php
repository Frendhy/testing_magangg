<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Member: view table only
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/table', [ProfileController::class, 'table'])->name('profile.table');
});

// Admin: full access
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard',               [ProfileController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/profile/form',            [ProfileController::class, 'form'])->name('profile.form');
    Route::post('/profile/store',          [ProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/summary',         [ProfileController::class, 'summary'])->name('profile.summary');
    Route::get('/profile/{profile}/edit',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/{profile}',       [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/{profile}',    [ProfileController::class, 'destroy'])->name('profile.destroy');
});