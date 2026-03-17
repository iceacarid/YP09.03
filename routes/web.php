<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Регистрация
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Вход
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Выход
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 2FA подтверждение при входе
Route::get('/2fa', [TwoFactorController::class, 'showForm'])->name('2fa.form');
Route::post('/2fa', [TwoFactorController::class, 'verify'])->name('2fa.verify');

// Восстановление пароля
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.forgot.send');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.reset');

// Личный кабинет (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/change-password', [DashboardController::class, 'changePassword'])->name('dashboard.changePassword');

    // 2FA управление через email-подтверждение
    Route::post('/dashboard/2fa/enable',   [DashboardController::class, 'requestEnableTwoFactor'])->name('dashboard.2fa.enable');
    Route::post('/dashboard/2fa/disable',  [DashboardController::class, 'requestDisableTwoFactor'])->name('dashboard.2fa.disable');
    Route::get('/dashboard/2fa/confirm/{token}', [DashboardController::class, 'confirmTwoFactor'])->name('2fa.confirm');
});
