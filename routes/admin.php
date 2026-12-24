<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminShipmentController;
use App\Http\Controllers\Admin\SendEmailController;
use App\Http\Controllers\Admin\SettingsController;

Route::middleware('web')->prefix('admin')->name('admin.')->group(function () {

    // Admin Auth
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/shipments', [AdminShipmentController::class, 'index'])->name('shipments');
        Route::get('/book', [AdminShipmentController::class, 'bookcargo'])->name('book');
        Route::get('/shipments/{shipment}', [AdminShipmentController::class, 'show'])->name('shipments.show');
        Route::post('/shipments/{shipment}/status', [AdminShipmentController::class, 'updateStatus'])->name('shipments.status');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('change.password');
        Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('change.password.post');

        // Admin email composer
        Route::get('/send-email', [SendEmailController::class, 'index'])->name('send.email');
        Route::post('/send-email', [SendEmailController::class, 'send'])->name('send.email.post');

        // Sent email history
        Route::get('/sent-emails', [SendEmailController::class, 'sentEmails'])->name('sent-emails');
        Route::delete('/sent-emails/{email}', [SendEmailController::class, 'destroy'])->name('sent-emails.destroy');
        Route::delete('/sent-emails', [SendEmailController::class, 'clearAll'])->name('sent-emails.clear');
    });
});
