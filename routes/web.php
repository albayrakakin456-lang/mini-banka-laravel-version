<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kayit', [RegisterController::class, 'create'])->name('register');
Route::post('/kayit', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::middleware('auth')->group(function () {
    Route::get('/panel', [DashboardController::class, 'index'])->name('panel');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/transfer', [TransferController::class, 'create'])->name('transfer');
    Route::post('/transfer', [TransferController::class, 'store'])->name('transfer.store');

    Route::get('/islemler', [TransactionController::class, 'index'])->name('transactions.index');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.index');
