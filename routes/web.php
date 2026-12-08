<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicTicketController;
use Illuminate\Support\Facades\Route;

// Rute Publik (Tanpa Login)
Route::get('/', [PublicTicketController::class, 'index'])->name('home');
Route::post('/lapor', [PublicTicketController::class, 'store'])->name('ticket.store');
Route::get('/lacak', [PublicTicketController::class, 'track'])->name('ticket.track');

// Rute Autentikasi Staf
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Admin Terproteksi Middleware Auth
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tickets/{ticket}', [AdminController::class, 'showTicket'])->name('tickets.show');
    Route::put('/tickets/{ticket}', [AdminController::class, 'updateTicket'])->name('tickets.update');
    Route::delete('/tickets/{ticket}', [AdminController::class, 'destroyTicket'])->name('tickets.destroy');
    Route::get('/export-csv', [AdminController::class, 'exportCsv'])->name('export.csv');

    // CRUD Master Kategori
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
});