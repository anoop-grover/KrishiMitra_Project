<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdvisoryController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\CropRecommendationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmerProfileController;
use App\Http\Controllers\PestController;
use App\Http\Controllers\PestAlertController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('crops', CropController::class);
    Route::get('/crop-recommendations', [CropController::class, 'recommendations'])->name('crops.recommendations');
    Route::get('/crop-analytics', [CropController::class, 'analytics'])->name('crops.analytics');
    Route::get('/crop-calendar', [CropController::class, 'calendar'])->name('crops.calendar');

    Route::prefix('farmers')->name('farmers.')->group(function () {
        Route::get('/', [FarmerProfileController::class, 'index'])->name('index');
        Route::get('/create', [FarmerProfileController::class, 'create'])->name('create');
        Route::post('/', [FarmerProfileController::class, 'store'])->name('store');
        Route::get('/{farmer}/edit', [FarmerProfileController::class, 'edit'])->whereNumber('farmer')->name('edit');
        Route::put('/{farmer}', [FarmerProfileController::class, 'update'])->whereNumber('farmer')->name('update');
        Route::delete('/{farmer}', [FarmerProfileController::class, 'destroy'])->whereNumber('farmer')->name('destroy');
    });

    Route::resource('weather', WeatherController::class);
    Route::get('/weather-logs', [WeatherController::class, 'logs'])->name('weather.logs');
    Route::resource('pests', PestAlertController::class)->except(['show']);
    Route::get('/pest-identification', [PestController::class, 'identify'])->name('pests.identify');
    Route::post('/pest-reports', [PestController::class, 'storeReport'])->name('pests.reports.store');
    Route::get('/pest-reports', [PestController::class, 'reports'])->name('pests.reports');
    Route::get('/pest-reports/{pestReport}', [PestController::class, 'showReport'])->name('pests.reports.show');

    Route::resource('advisory', AdvisoryController::class);
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts', [AlertController::class, 'store'])->name('alerts.store');
    Route::patch('/alerts/{alert}/read', [AlertController::class, 'markRead'])->name('alerts.read');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/crops', [ReportController::class, 'crops'])->name('reports.crops');
    Route::get('/reports/weather', [ReportController::class, 'weather'])->name('reports.weather');

    Route::get('/recommendations', [CropRecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/recommendations', [CropRecommendationController::class, 'store'])->name('recommendations.store');
    Route::get('/recommendations/{advisoryRequest}', [CropRecommendationController::class, 'show'])->whereNumber('advisoryRequest')->name('recommendations.show');

    Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
});
