<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmissionActivityController;
use App\Http\Controllers\OffsetActionController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('factors', Admin\EmissionFactorController::class)->except('show');
        Route::resource('rewards', Admin\RewardController::class)->except('show');
    });

    Route::middleware('role:user')->group(function () {
        Route::get('/calculator', [CalculatorController::class, 'index'])->name('calculator');
        Route::post('/calculator', [CalculatorController::class, 'calculate'])->name('calculator.calculate');
        Route::resource('activities', EmissionActivityController::class)->except('show');
        Route::resource('offsets', OffsetActionController::class)->except('show');
        Route::get('/rewards', [RewardController::class, 'index'])->name('rewards.index');
        Route::post('/rewards/{reward}/redeem', [RewardController::class, 'redeem'])->name('rewards.redeem');
    });
});