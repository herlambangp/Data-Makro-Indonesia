<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\BpsProxyController;
use App\Http\Controllers\Api\GeoJsonController;
use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| Auth Routes (Guest only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // Google OAuth
    Route::get('/auth/google',          [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    // BPS SSO (Keycloak)
    Route::get('/auth/bps-sso',      [AuthController::class, 'redirectToBpsSso'])->name('auth.bps-sso');
    Route::get('/auth/bps/callback', [AuthController::class, 'handleBpsCallback'])->name('auth.bps.callback');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Industri
    Route::get('/industri', [IndustryController::class, 'index'])->name('industry.index');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


});

/*
|--------------------------------------------------------------------------
| API Routes (no auth)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->group(function () {
    Route::get('/proxy',         [BpsProxyController::class, 'proxy'])->name('api.proxy');
    Route::get('/geojson',       [GeoJsonController::class, 'index'])->name('api.geojson');
    Route::get('/industry-data', [IndustryController::class, 'apiData'])->name('api.industry.data');
});
