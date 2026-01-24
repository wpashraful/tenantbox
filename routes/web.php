<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\LegalController;

// Landing page for guests, redirect to dashboard if authenticated
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('home');

// Legal pages (public access for payment gateway compliance)
Route::get('/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/refund', [LegalController::class, 'refund'])->name('legal.refund');

// Protected routes - require authentication and email verification with rate limiting
// Limit to 60 requests per minute per user
Route::middleware(['auth', 'verified', 'throttle:60,1'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/logo', [SettingsController::class, 'uploadLogo'])->name('settings.logo');
    Route::post('/settings/toggle-auto-email', [SettingsController::class, 'toggleAutoEmail'])->name('settings.toggle-auto-email');
    Route::post('/settings/send-reminders-now', [SettingsController::class, 'sendRemindersNow'])->name('settings.send-reminders-now');
    Route::get('/tenant/{id}', [TenantController::class, 'show'])->name('tenant.show');
    Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
    Route::put('/tenants/{id}', [TenantController::class, 'update'])->name('tenants.update');
    Route::delete('/tenants/{id}', [TenantController::class, 'destroy'])->name('tenants.destroy');
    Route::post('/tenants/{id}/notify', [TenantController::class, 'sendNotification'])->name('tenants.notify');
    
    // Document management routes
    Route::post('/tenants/{id}/documents/upload', [TenantController::class, 'uploadDocument'])->name('tenants.documents.upload');
    Route::delete('/tenants/{id}/documents/{type}', [TenantController::class, 'deleteDocument'])->name('tenants.documents.delete');
    Route::get('/tenants/{id}/documents/{type}/download', [TenantController::class, 'downloadDocument'])->name('tenants.documents.download');
    
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');
    
    // Import/Export routes
    Route::get('/export/tenants', [ImportExportController::class, 'exportTenants'])->name('export.tenants');
    Route::get('/export/payments', [ImportExportController::class, 'exportPayments'])->name('export.payments');
    Route::post('/import/tenants', [ImportExportController::class, 'importTenants'])->name('import.tenants');
    Route::post('/import/payments', [ImportExportController::class, 'importPayments'])->name('import.payments');
    Route::get('/templates/tenant', [ImportExportController::class, 'downloadTenantTemplate'])->name('templates.tenant');
    Route::get('/templates/payment', [ImportExportController::class, 'downloadPaymentTemplate'])->name('templates.payment');
});

// Include Breeze auth routes (login, register, logout, etc.)
// Note: Auth routes have their own rate limiting in auth.php
require __DIR__.'/auth.php';
