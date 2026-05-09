<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LicenceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════
// AUTH ROUTES
// ═══════════════════════════════════════════════
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth')
     ->name('logout');

// ═══════════════════════════════════════════════
// PROTECTED ROUTES
// ═══════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── CLIENTS ──────────────────────────────────
    Route::middleware('can:view clients')->group(function () {
        Route::resource('clients', ClientController::class);
    });

    // ─── PRODUCTS ─────────────────────────────────
    Route::middleware('can:view products')->group(function () {
        Route::resource('products', ProductController::class);
    });

    // ─── LICENCES ─────────────────────────────────
    Route::middleware('can:view licences')->group(function () {
        Route::resource('licences', LicenceController::class);
        Route::get('/api/generate-key', [LicenceController::class, 'generateKey'])->name('licences.generate-key');
    });

    // ─── TICKETS ──────────────────────────────────
    Route::middleware('can:view tickets')->group(function () {
        Route::resource('tickets', TicketController::class);
        Route::post('/tickets/{ticket}/notes', [TicketController::class, 'addNote'])->name('tickets.notes.store');
        Route::get('/api/clients/{client}/licences', [TicketController::class, 'getLicences'])->name('api.client.licences');
    });

    // ─── NOTIFICATIONS ────────────────────────────
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::get('/count', [NotificationController::class, 'getUnreadCount'])->name('count');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
    });

    // ─── REPORTS (Admin only) ────────────────────
    Route::middleware('can:view reports')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/tickets/pdf', [ReportController::class, 'exportTicketsPdf'])->name('tickets.pdf');
        Route::get('/licences/pdf', [ReportController::class, 'exportLicencesPdf'])->name('licences.pdf');
        Route::get('/tickets/excel', [ReportController::class, 'exportTicketsExcel'])->name('tickets.excel');
        Route::get('/licences/excel', [ReportController::class, 'exportLicencesExcel'])->name('licences.excel');
    });

    // ─── USERS (Admin only) ───────────────────────
    Route::middleware('can:view users')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });
});
