<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgePredictionController;
use App\Http\Controllers\HealthHistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('prediction.index');
    }
    return view('auth.login'); // <-- Ini penyebab error karena view auth.login tidak ada
});

// Register only the auth routes this app uses (Login/Register/Logout)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    // Update route home untuk langsung ke prediksi
    Route::get('/home', function () {
        return redirect()->route('prediction.index');
    })->name('home');
    
    // Age prediction routes
    Route::get('/prediction', [AgePredictionController::class, 'index'])->name('prediction.index');
    Route::post('/prediction/update-profile', [AgePredictionController::class, 'updateHealthProfile'])->name('prediction.update-profile');
    
    // Health history routes
    Route::resource('health-history', HealthHistoryController::class);
    
    // Recommendations
    Route::get('/recommendations', function () {
        $user = auth()->user();
        $recommendations = app(AgePredictionController::class)->getRecommendations($user);
        return view('recommendations.index', compact('recommendations', 'user'));
    })->name('recommendations.index');

    Route::get('/prediction', [AgePredictionController::class, 'index'])
    ->name('prediction.index')
    ->middleware('web'); 
});