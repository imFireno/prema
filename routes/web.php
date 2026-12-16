<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', fn () => view('home'))->name('home');
    Route::get('/konfigurasi-ai', fn () => view('konfigurasi-ai'))->name('konfigurasi');
    Route::get('/riwayat-referensi', fn () => view('riwayat-referensi'))->name('riwayat');
    Route::post('/api/recommend', [RecommendationController::class, 'recommend'])->name('api.recommend');
    Route::get('/api/locations', [RecommendationController::class, 'locations'])->name('api.locations');
    Route::get('/api/history', [HistoryController::class, 'index'])->name('api.history.index');
    Route::post('/api/history', [HistoryController::class, 'store'])->name('api.history.store');
    Route::delete('/api/history', [HistoryController::class, 'destroy'])->name('api.history.destroy');
    Route::get('/api/feedback', [FeedbackController::class, 'index'])->name('api.feedback.index');
    Route::post('/api/feedback', [FeedbackController::class, 'store'])->name('api.feedback.store');
    Route::delete('/api/feedback', [FeedbackController::class, 'destroy'])->name('api.feedback.destroy');
});
