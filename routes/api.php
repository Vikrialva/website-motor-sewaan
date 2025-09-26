<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RenterController;

// Public API Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    
    // Pemilik API Routes
    Route::middleware('role:pemilik')->prefix('owner')->group(function () {
        Route::post('/motors', [OwnerController::class, 'storeMotor']);
        Route::get('/motors', [OwnerController::class, 'motors']);
        Route::get('/revenue', [OwnerController::class, 'revenue']);
    });
    
    // Admin API Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/motors', [AdminController::class, 'motors']);
        Route::patch('/motors/{motor}/verify', [AdminController::class, 'verifyMotor']);
        Route::get('/bookings', [AdminController::class, 'bookings']);
        Route::patch('/bookings/{booking}/confirm', [AdminController::class, 'confirmBooking']);
        Route::get('/reports/revenue', [AdminController::class, 'reports']);
    });
    
    // Penyewa API Routes
    Route::middleware('role:penyewa')->prefix('renter')->group(function () {
        Route::get('/motors', [RenterController::class, 'motors']);
        Route::post('/bookings', [RenterController::class, 'createBooking']);
        Route::get('/bookings', [RenterController::class, 'bookings']);
        Route::get('/bookings/history', [RenterController::class, 'history']);
    });
});