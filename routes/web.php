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
use App\Http\Controllers\RiskWeightController;
use App\Http\Controllers\RiskRecommendationController;
use App\Http\Controllers\RiskLevelController;
use App\Http\Controllers\RiskCapController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\GoogleAuthController;

Route::get('/', [DashboardController::class, 'index'])->name('landing');

// Google OAuth Routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Test route
Route::get('/auth/test', function() {
    return response()->json([
        'authenticated' => Auth::check(),
        'user' => Auth::user(),
        'session_id' => session()->getId(),
    ]);
})->name('auth.test');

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
    Route::get('/weather', [WeatherController::class, 'index'])->name('weather');

    Route::prefix('/analytics')->name('analytics.')->controller(AnalyticsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
    });

    Route::prefix('/settings')->name('settings.')->controller(ProfileSettingsController::class)->group(function () {
        Route::get('/profile', 'profile')->name('profile');
        Route::put('/password', 'UpdatePassword')->name('update-password');
    });

    Route::prefix('/contractor')->name('contractor.')->controller(ContractorController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}/details', 'show')->name('show');
    });

    Route::prefix('/risk-assessment')->name('risk-assessment.')->controller(RiskAssessmentController::class)->group(function () {
        // Route::get('/', 'index')->name('index');
        Route::get('/{id}/new', 'create')->name('create');
        Route::get('/{id}/details', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/{id}/store', 'store')->name('store');
        Route::patch('/{id}/restore', 'restore')->name('restore');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::patch('/{id}/close-out', [RiskAssessmentController::class, 'closeOut'])->name('close-out');
    });


    Route::prefix('/projects')->name('projects.')->controller(ProjectController::class)->group(function () {
        Route::get('/active', [ProjectController::class, 'index'])->defaults('status', 'active')->name('active');
        Route::get('/archived', [ProjectController::class, 'index'])->defaults('status', 'archived')->name('archived');
        Route::get('/deleted', [ProjectController::class, 'index'])->defaults('status', 'deleted')->name('deleted');

        Route::get('/new', [ProjectController::class, 'create'])->name('create');
        Route::post('/store', [ProjectController::class, 'store'])->name('store');

        Route::get('/{id}/details', [ProjectController::class, 'show'])->whereNumber('id')->name('show');
    });

    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/{id}/edit', [ProjectController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('/{id}', [ProjectController::class, 'update'])->whereNumber('id')->name('update');

        Route::patch('/{id}/archive', [ProjectController::class, 'archive'])->whereNumber('id')->name('archive');
        Route::patch('/{id}/unarchive', [ProjectController::class, 'unarchive'])->whereNumber('id')->name('unarchive');
        Route::delete('/{id}', [ProjectController::class, 'destroy'])->whereNumber('id')->name('destroy');
        Route::patch('/{id}/restore', [ProjectController::class, 'restore'])->whereNumber('id')->name('restore');
    });

    Route::prefix('/users')->name('users.')->controller(UsersController::class)->group(function () {
        Route::put('/update/{id}', 'update')->name('update');
    });
});

Route::middleware(['auth', 'UserType:admin'])->group(function () {
    Route::get('/configurations', [SettingController::class, 'settings'])->name('settings');

    Route::prefix('/users')->name('users.')->controller(UsersController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::prefix('/contractor')->name('contractor.')->controller(ContractorController::class)->group(function () {
        Route::get('/new', 'create')->name('create');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });

    Route::prefix('/risk-settings')->name('risk-settings.')->controller(RiskSettingController::class)->group(function () {
        Route::get('/', [RiskSettingController::class, 'edit'])->name('edit');
        Route::put('/', [RiskSettingController::class, 'update'])->name('update');
    });

    Route::prefix('/risk-weights')->name('risk-weights.')->controller(RiskWeightController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/', 'update')->name('update');
    });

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
});
