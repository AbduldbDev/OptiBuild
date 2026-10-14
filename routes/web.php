<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;


Route::get('/', [DashboardController::class, 'index'])->name('landing');



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('ShowLogin');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('ShowRegister');

Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/register/otp', [RegisterController::class, 'showOtpVerifyForm'])->name('showOtpVerifyForm');
Route::post('/register/otp', [RegisterController::class, 'verify'])->name('verifyOtp');
Route::post('/register/otp-resend', [RegisterController::class, 'resend'])->name('resendOtp');


Route::middleware(['auth', 'UserType:user'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');


});