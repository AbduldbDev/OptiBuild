<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProfileSettingsController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\RiskAssessmentController;
use App\Http\Controllers\RiskSettingController;
use App\Http\Controllers\RiskRecommendationController;
use App\Http\Controllers\RiskLevelController;
use App\Http\Controllers\RiskCapController;

Route::get('/', [DashboardController::class, 'index'])->name('landing');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('ShowLogin');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('ShowRegister');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/register/otp', [RegisterController::class, 'showOtpVerifyForm'])->name('showOtpVerifyForm');
Route::post('/register/otp', [RegisterController::class, 'verify'])->name('verifyOtp');
Route::post('/register/otp-resend', [RegisterController::class, 'resend'])->name('resendOtp');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('ShowForgotPassword');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

Route::middleware(['auth', 'UserType:user,admin'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::prefix('/users')->name('users.')->controller(UsersController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::prefix('/contractor')->name('contractor.')->controller(ContractorController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/details', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::prefix('/risk-assessment')->name('risk-assessment.')->controller(RiskAssessmentController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/details', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::patch('/{id}/close-out', [RiskAssessmentController::class, 'closeOut'])->name('close-out');
    });

    Route::get('/risk-settings', [RiskSettingController::class, 'edit'])->name('risk-settings.edit');
    Route::put('/risk-settings', [RiskSettingController::class, 'update'])->name('risk-settings.update');
    Route::get('/risk-settings/weights', [RiskSettingController::class, 'editWeights'])->name('risk-settings.weights.edit');
    Route::put('/risk-settings/weights', [RiskSettingController::class, 'updateWeights'])->name('risk-settings.weights.update');

    Route::prefix('/risk-recommendations')->name('risk-recommendations.')->controller(RiskRecommendationController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/details', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::prefix('/risk-levels')->name('risk-levels.')->controller(RiskLevelController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/details', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::prefix('/risk-caps')->name('risk-caps.')->controller(RiskCapController::class)->group(function () {
        Route::get('/', [RiskCapController::class, 'index'])->name('index');
        Route::get('/{id}/edit', [RiskCapController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [RiskCapController::class, 'update'])->name('update');
    });

    // Route::get('/risk-caps', [RiskCapController::class, 'index'])->name('risk-caps.index');
    // Route::get('/risk-caps/{id}/edit', [RiskCapController::class, 'edit'])->name('risk-caps.edit');
    // Route::put('/risk-caps/{cap}', [RiskCapController::class, 'update'])->name('risk-caps.update');
});


Route::middleware(['auth', 'UserType:user,admin'])->group(function () {

    Route::prefix('/settings')->name('settings.')->controller(ProfileSettingsController::class)->group(function () {
        Route::get('/profile', 'profile')->name('profile');
        Route::put('/password', 'UpdatePassword')->name('update-password');
    });
});
