<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RenterController;
use App\Http\Controllers\ReturnController;
use Livewire\Volt\Volt;



//route default nya
Route::get('/', function () {
    return view('welcome');
})->name('home');
// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Separate Login Routes for Each Role
Route::get('/admin/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'login']);
Route::post('/admin/logout', [App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('/owner/login', [App\Http\Controllers\Auth\OwnerAuthController::class, 'showLogin'])->name('owner.login');
Route::post('/owner/login', [App\Http\Controllers\Auth\OwnerAuthController::class, 'login']);
Route::post('/owner/logout', [App\Http\Controllers\Auth\OwnerAuthController::class, 'logout'])->name('owner.logout');

Route::get('/renter/login', [App\Http\Controllers\Auth\RenterAuthController::class, 'showLogin'])->name('renter.login');
Route::post('/renter/login', [App\Http\Controllers\Auth\RenterAuthController::class, 'login']);
Route::post('/renter/logout', [App\Http\Controllers\Auth\RenterAuthController::class, 'logout'])->name('renter.logout');

// Legacy routes for compatibility
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard redirect route
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Admin Routes - Dengan guard terpisah
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/motors', [AdminController::class, 'motors'])->name('motors');
        Route::get('/motors/{motor}', [AdminController::class, 'showMotor'])->name('motors.show');
        Route::get('/motors/{motor}/edit', [AdminController::class, 'editMotor'])->name('motors.edit');
        Route::patch('/motors/{motor}', [AdminController::class, 'updateMotor'])->name('motors.update');
        Route::delete('/motors/{motor}', [AdminController::class, 'deleteMotor'])->name('motors.delete');
        Route::patch('/motors/{motor}/status', [AdminController::class, 'updateStatus'])->name('motors.status');
        Route::patch('/motors/{motor}/verify', [AdminController::class, 'verifyMotor'])->name('motors.verify');
        Route::patch('/motors/{motor}/reject', [AdminController::class, 'rejectMotor'])->name('motors.reject');
        Route::get('/motors/{motor}/returns', [AdminController::class, 'getMotorReturn'])->name('motors.returns');
        Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
        Route::patch('/bookings/{booking}/confirm', [AdminController::class, 'confirmBooking'])->name('bookings.confirm');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        
        // User Management Routes
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        
        // Return Routes for Admin
        Route::get('/returns', [ReturnController::class, 'adminIndex'])->name('returns.index');
        Route::get('/returns/{return}', [ReturnController::class, 'adminShow'])->name('returns.show');
        Route::patch('/returns/{return}/confirm', [ReturnController::class, 'confirmReturn'])->name('returns.confirm');
    });
    
    // Owner Routes - Dengan guard terpisah
    Route::prefix('owner')->name('owner.')->middleware('owner.auth')->group(function () {
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
        Route::get('/motors', [OwnerController::class, 'motors'])->name('motors');
        Route::get('/motors/create', [OwnerController::class, 'createMotor'])->name('motors.create');
        Route::post('/motors', [OwnerController::class, 'storeMotor'])->name('motors.store');
        Route::get('/revenue', [OwnerController::class, 'revenue'])->name('revenue');
    });
    
    // Renter Routes - Dengan guard terpisah
    Route::prefix('renter')->name('renter.')->middleware('renter.auth')->group(function () {
        Route::get('/dashboard', [RenterController::class, 'dashboard'])->name('dashboard');
        Route::get('/motors', [RenterController::class, 'motors'])->name('motors');
        Route::post('/bookings', [RenterController::class, 'createBooking'])->name('bookings.store');
        Route::get('/bookings', [RenterController::class, 'bookings'])->name('bookings');
        Route::get('/history', [RenterController::class, 'history'])->name('history');
        Route::post('/payment', [RenterController::class, 'storePayment'])->name('payment.store');
        
        // Return Routes for Renter
        Route::get('/returns', [ReturnController::class, 'renterIndex'])->name('returns.index');
        Route::post('/returns/{booking}', [ReturnController::class, 'requestReturn'])->name('returns.request');
    });
